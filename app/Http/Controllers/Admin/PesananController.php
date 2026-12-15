<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $sumber = (string) $request->query('sumber', '');
        $kata = trim((string) $request->query('q', ''));

        $daftarPesanan = Transaksi::with(['pembayaran', 'struk'])
            ->when(in_array($status, ['menunggu_pembayaran', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->when(in_array($sumber, ['web', 'toko'], true),
                fn ($q) => $q->where('sumber', $sumber)
            )
            ->when($kata !== '', function ($q) use ($kata) {
                $aman = addcslashes($kata, '%_\\');
                $q->where(function ($sub) use ($aman) {
                    $sub->where('kode_transaksi', 'like', '%' . $aman . '%')
                        ->orWhere('nama_pembeli', 'like', '%' . $aman . '%');
                });
            })
            ->orderByDesc('id_transaksi')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pesanan.index', compact('daftarPesanan', 'status', 'sumber', 'kata'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['detail.aroma', 'detail.botol', 'pembayaran.adminVerifikasi', 'struk.admin', 'admin']);
        $pembayaran = $transaksi->pembayaran->sortByDesc('id_pembayaran')->first();

        return view('admin.pesanan.show', compact('transaksi', 'pembayaran'));
    }

    /** Verifikasi atau tolak bukti pembayaran oleh admin. */
    public function verifikasiPembayaran(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:berhasil,gagal'],
        ], [
            'aksi.required' => 'Pilih tindakan verifikasi pembayaran.',
            'aksi.in'       => 'Tindakan verifikasi tidak valid.',
        ]);

        $pembayaran = $transaksi->pembayaran()->latest('id_pembayaran')->first();
        if (! $pembayaran) {
            return back()->with('galat', 'Data pembayaran tidak ditemukan.');
        }

        $idAdmin = (int) auth('admin')->id();

        DB::transaction(function () use ($transaksi, $pembayaran, $data, $idAdmin): void {
            if ($data['aksi'] === 'berhasil') {
                $pembayaran->update([
                    'status_bayar'        => 'berhasil',
                    'waktu_bayar'         => $pembayaran->waktu_bayar ?? now(),
                    'id_admin_verifikasi' => $idAdmin,
                ]);

                if ($transaksi->status === 'menunggu_pembayaran') {
                    $transaksi->update([
                        'status'   => 'diproses',
                        'id_admin' => $idAdmin,
                    ]);
                }
            } else {
                $pembayaran->update([
                    'status_bayar'        => 'gagal',
                    'id_admin_verifikasi' => $idAdmin,
                ]);
            }
        });

        $pesan = $data['aksi'] === 'berhasil'
            ? 'Pembayaran berhasil diverifikasi.'
            : 'Pembayaran ditandai gagal.';

        return redirect()->route('admin.pesanan.show', $transaksi)->with('sukses', $pesan);
    }

    /** Ubah status pesanan dan terbitkan struk otomatis saat siap_diambil / selesai. */
    public function ubahStatus(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu_pembayaran,diproses,siap_diambil,selesai,dibatalkan'],
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in'       => 'Status pesanan tidak valid.',
        ]);

        $idAdmin = (int) auth('admin')->id();
        $statusBaru = $data['status'];

        DB::transaction(function () use ($transaksi, $statusBaru, $idAdmin): void {
            $transaksi->update([
                'status'   => $statusBaru,
                'id_admin' => $idAdmin,
            ]);

            if (in_array($statusBaru, ['siap_diambil', 'selesai'], true)) {
                TransaksiService::terbitkanStruk($transaksi, $idAdmin);
            }

            if ($statusBaru === 'selesai') {
                $pembayaran = $transaksi->pembayaran()->latest('id_pembayaran')->first();
                if ($pembayaran && $pembayaran->metode === 'tunai' && $pembayaran->status_bayar === 'menunggu') {
                    $pembayaran->update([
                        'status_bayar'        => 'berhasil',
                        'waktu_bayar'         => now(),
                        'id_admin_verifikasi' => $idAdmin,
                    ]);
                }
            }
        });

        return redirect()->route('admin.pesanan.show', $transaksi)
            ->with('sukses', 'Status pesanan diperbarui.');
    }

    /** Tampilkan halaman struk siap cetak (terbit saat siap_diambil / selesai). */
    public function struk(Transaksi $transaksi)
    {
        $transaksi->load(['detail.aroma', 'detail.botol', 'pembayaran', 'struk.admin']);

        if (! $transaksi->struk) {
            if (in_array($transaksi->status, ['siap_diambil', 'selesai'], true)) {
                $struk = TransaksiService::terbitkanStruk($transaksi, (int) auth('admin')->id());
                $transaksi->setRelation('struk', $struk->load('admin'));
            } else {
                return redirect()->route('admin.pesanan.show', $transaksi)
                    ->with('galat', 'Struk baru diterbitkan saat pesanan berstatus Siap Diambil atau Selesai.');
            }
        }

        $pembayaran = $transaksi->pembayaran->sortByDesc('id_pembayaran')->first();

        return view('admin.pesanan.struk', compact('transaksi', 'pembayaran'));
    }
}
