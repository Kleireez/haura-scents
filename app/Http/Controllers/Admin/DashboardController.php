<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aroma;
use App\Models\Botol;
use App\Models\DaftarTungguStok;
use App\Models\KategoriAroma;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $awalHari = now()->startOfDay();

        $menungguVerifikasi = Transaksi::where('status', 'menunggu_pembayaran')->count();
        $pesananHariIni = Transaksi::where('tanggal_transaksi', '>=', $awalHari)->count();
        $totalHariIni = (int) Transaksi::where('tanggal_transaksi', '>=', $awalHari)
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_harga');
        $aromaKosong = Aroma::where('aktif', 1)->where('status_stok', 'kosong')->count();
        $menungguTunggu = DaftarTungguStok::where('status', 'menunggu')->count();

        $pesananMenunggu = Transaksi::with(['pembayaran', 'detail.aroma'])
            ->where('status', 'menunggu_pembayaran')
            ->orderByDesc('id_transaksi')
            ->limit(5)
            ->get();

        $pesananDiproses = Transaksi::with(['pembayaran', 'detail.aroma'])
            ->where('status', 'diproses')
            ->orderByDesc('id_transaksi')
            ->limit(5)
            ->get();

        $pesananSiap = Transaksi::with(['pembayaran', 'detail.aroma', 'struk'])
            ->where('status', 'siap_diambil')
            ->orderByRaw('CASE WHEN tanggal_ambil IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('tanggal_ambil')
            ->orderByDesc('id_transaksi')
            ->limit(6)
            ->get();

        $jumlahAromaAktif = Aroma::where('aktif', 1)->count();
        $jumlahKategori = KategoriAroma::count();
        $jumlahBotolAktif = Botol::where('aktif', 1)->count();

        $daftarAromaKosong = Aroma::where('aktif', 1)
            ->where('status_stok', 'kosong')
            ->with(['daftarTunggu' => fn ($q) => $q->where('status', 'menunggu')->orderBy('id_tunggu')])
            ->orderBy('nama_aroma')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'menungguVerifikasi',
            'pesananHariIni',
            'totalHariIni',
            'aromaKosong',
            'menungguTunggu',
            'pesananMenunggu',
            'pesananDiproses',
            'pesananSiap',
            'jumlahAromaAktif',
            'jumlahKategori',
            'jumlahBotolAktif',
            'daftarAromaKosong'
        ));
    }
}
