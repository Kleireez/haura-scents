<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class StatusPesananController extends Controller
{
    /** Form cek status pesanan (/cek-pesanan). */
    public function index(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        if ($kode !== '') {
            return redirect()->route('pesanan.show', $kode);
        }

        return view('pembeli.status', [
            'transaksi'  => null,
            'pembayaran' => null,
            'kodeInput'  => old('kode_transaksi', ''),
        ]);
    }

    /** Proses pencarian kode transaksi dari form. */
    public function cari(Request $request)
    {
        $data = $request->validate([
            'kode_transaksi' => ['required', 'string', 'max:20'],
        ], [
            'kode_transaksi.required' => 'Masukkan kode transaksi terlebih dahulu.',
            'kode_transaksi.max'      => 'Kode transaksi maksimal 20 karakter.',
        ]);

        $kode = strtoupper(trim($data['kode_transaksi']));
        $ada = Transaksi::where('kode_transaksi', $kode)->exists();

        if (! $ada) {
            return redirect()->route('pesanan.cek')
                ->withInput(['kode_transaksi' => $kode])
                ->with('galat', 'Kode transaksi "' . $kode . '" tidak ditemukan. Periksa kembali kode pesanan Anda.');
        }

        return redirect()->route('pesanan.show', $kode);
    }

    /** Tampilkan status pesanan lengkap berdasarkan kode transaksi (/pesanan/{kode}). */
    public function show(string $kode)
    {
        $kodeBersih = strtoupper(trim($kode));

        $transaksi = Transaksi::with(['detail.aroma', 'detail.botol', 'pembayaran', 'struk'])
            ->where('kode_transaksi', $kodeBersih)
            ->first();

        if (! $transaksi) {
            return redirect()->route('pesanan.cek')
                ->withInput(['kode_transaksi' => $kodeBersih])
                ->with('galat', 'Kode transaksi "' . $kodeBersih . '" tidak ditemukan. Periksa kembali kode pesanan Anda.');
        }

        $pembayaran = $transaksi->pembayaran->sortByDesc('id_pembayaran')->first();

        return view('pembeli.status', [
            'transaksi'  => $transaksi,
            'pembayaran' => $pembayaran,
            'kodeInput'  => $transaksi->kode_transaksi,
        ]);
    }
}
