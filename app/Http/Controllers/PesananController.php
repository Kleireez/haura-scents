<?php

namespace App\Http\Controllers;

use App\Models\Aroma;
use App\Models\Botol;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    /** Tampilkan form pemesanan pembeli (tanpa login). */
    public function create(Request $request)
    {
        $daftarAroma = Aroma::with('kategori')
            ->where('aktif', 1)
            ->where('status_stok', 'tersedia')
            ->orderByDesc('populer')
            ->orderBy('nama_aroma')
            ->get();

        $daftarBotol = Botol::where('aktif', 1)
            ->orderBy('ukuran_ml')
            ->orderBy('nama_botol')
            ->get();

        $aromaQuery = (int) $request->query('aroma', 0);
        $aromaDipilih = $daftarAroma->contains('id_aroma', $aromaQuery) ? $aromaQuery : null;

        return view('pembeli.pesan', compact('daftarAroma', 'daftarBotol', 'aromaDipilih'));
    }

    /** Validasi dan simpan pesanan baru dari web. */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pembeli'       => ['required', 'string', 'max:100'],
            'no_whatsapp'        => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'tanggal_ambil'      => ['nullable', 'date', 'after_or_equal:today'],
            'catatan'            => ['nullable', 'string', 'max:1000'],
            'metode_bayar'       => ['required', 'in:qris,transfer_bank,tunai'],
            'item'               => ['required', 'array', 'min:1'],
            'item.*.id_aroma'    => ['required', 'integer'],
            'item.*.jumlah_ml'   => ['required', 'integer', 'min:1', 'max:1000'],
            'item.*.jenis_botol' => ['required', 'in:bawa_sendiri,dari_toko'],
            'item.*.id_botol'    => ['nullable', 'integer', 'required_if:item.*.jenis_botol,dari_toko'],
        ], [
            'nama_pembeli.required'           => 'Nama pembeli wajib diisi.',
            'nama_pembeli.max'                => 'Nama pembeli maksimal 100 karakter.',
            'no_whatsapp.required'            => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.min'                 => 'Nomor WhatsApp minimal 8 karakter.',
            'no_whatsapp.max'                 => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_whatsapp.regex'               => 'Format nomor WhatsApp hanya boleh berisi angka, +, -, spasi, atau tanda kurung.',
            'tanggal_ambil.date'              => 'Perkiraan tanggal ambil tidak valid.',
            'tanggal_ambil.after_or_equal'    => 'Perkiraan tanggal ambil tidak boleh sebelum hari ini.',
            'catatan.max'                     => 'Catatan maksimal 1000 karakter.',
            'metode_bayar.required'           => 'Pilih metode pembayaran.',
            'metode_bayar.in'                 => 'Metode pembayaran tidak valid.',
            'item.required'                   => 'Pilih minimal satu aroma untuk dipesan.',
            'item.min'                        => 'Pilih minimal satu aroma untuk dipesan.',
            'item.*.id_aroma.required'        => 'Pilih aroma pada setiap baris pesanan.',
            'item.*.jumlah_ml.required'       => 'Jumlah ml wajib diisi.',
            'item.*.jumlah_ml.integer'        => 'Jumlah ml harus berupa angka bulat.',
            'item.*.jumlah_ml.min'            => 'Jumlah ml minimal 1 ml.',
            'item.*.jumlah_ml.max'            => 'Jumlah ml maksimal 1000 ml per item.',
            'item.*.jenis_botol.required'     => 'Pilih jenis botol.',
            'item.*.jenis_botol.in'           => 'Jenis botol tidak valid.',
            'item.*.id_botol.required_if'     => 'Pilih botol toko jika memakai botol dari toko.',
        ]);

        $transaksi = TransaksiService::buat($validated, 'web');

        $pesan = $validated['metode_bayar'] === 'tunai'
            ? 'Pesanan berhasil dibuat dan sedang diproses. Simpan kode transaksi Anda dan bayar tunai saat mengambil di toko.'
            : 'Pesanan berhasil dibuat. Simpan kode transaksi Anda, lalu selesaikan pembayaran dan unggah bukti sebelum batas waktu.';

        return redirect()
            ->route('pesanan.bayar', $transaksi->kode_transaksi)
            ->with('sukses', $pesan);
    }

    /** Halaman instruksi pembayaran dan unggah bukti bayar. */
    public function bayar(string $kode)
    {
        $transaksi = Transaksi::with(['detail.aroma', 'detail.botol', 'pembayaran', 'struk'])
            ->where('kode_transaksi', $kode)
            ->firstOrFail();

        $pembayaran = $transaksi->pembayaran->sortByDesc('id_pembayaran')->first();
        if ($pembayaran) {
            $this->tandaiKedaluwarsaJikaLewat($pembayaran);
        }

        $bisaUnggah = $this->bisaUnggahBukti($transaksi, $pembayaran);

        return view('pembeli.bayar', compact('transaksi', 'pembayaran', 'bisaUnggah'));
    }

    /** Simpan file bukti pembayaran (hanya gambar jpg/jpeg/png maks 2 MB). */
    public function unggahBukti(Request $request, string $kode)
    {
        $transaksi = Transaksi::with('pembayaran')
            ->where('kode_transaksi', $kode)
            ->firstOrFail();

        $pembayaran = $transaksi->pembayaran->sortByDesc('id_pembayaran')->first();
        if ($pembayaran) {
            $this->tandaiKedaluwarsaJikaLewat($pembayaran);
        }

        if (! $this->bisaUnggahBukti($transaksi, $pembayaran)) {
            return redirect()
                ->route('pesanan.bayar', $kode)
                ->with('galat', 'Bukti pembayaran tidak dapat diunggah untuk status pesanan ini.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'Pilih file gambar bukti pembayaran terlebih dahulu.',
            'bukti_bayar.image'    => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_bayar.mimes'    => 'Format bukti pembayaran hanya boleh JPG, JPEG, atau PNG.',
            'bukti_bayar.max'      => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ]);

        $lama = $pembayaran->bukti_bayar;
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $pembayaran->update(['bukti_bayar' => $path]);

        if ($lama && $lama !== $path && Storage::disk('public')->exists($lama)) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()
            ->route('pesanan.bayar', $kode)
            ->with('sukses', 'Bukti pembayaran berhasil diunggah. Admin akan memverifikasi pembayaran Anda.');
    }

    private function tandaiKedaluwarsaJikaLewat(Pembayaran $pembayaran): void
    {
        if (
            $pembayaran->status_bayar === 'menunggu'
            && $pembayaran->bukti_bayar === null
            && $pembayaran->batas_waktu !== null
            && now()->gt($pembayaran->batas_waktu)
        ) {
            $pembayaran->update(['status_bayar' => 'kedaluwarsa']);
        }
    }

    private function bisaUnggahBukti(Transaksi $transaksi, ?Pembayaran $pembayaran): bool
    {
        if (! $pembayaran) {
            return false;
        }

        return in_array($pembayaran->metode, ['qris', 'transfer_bank'], true)
            && $transaksi->status === 'menunggu_pembayaran'
            && $pembayaran->status_bayar === 'menunggu';
    }
}
