<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aroma;
use App\Models\DaftarTungguStok;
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

        $pesananTerbaru = Transaksi::with('pembayaran')
            ->orderByDesc('id_transaksi')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'menungguVerifikasi',
            'pesananHariIni',
            'totalHariIni',
            'aromaKosong',
            'menungguTunggu',
            'pesananTerbaru'
        ));
    }
}
