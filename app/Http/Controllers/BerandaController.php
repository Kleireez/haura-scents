<?php

namespace App\Http\Controllers;

use App\Models\Aroma;
use App\Models\Botol;
use App\Models\KategoriAroma;

class BerandaController extends Controller
{
    public function index()
    {
        // Tampilkan koleksi aroma aktif (populer diutamakan) untuk etalase & filter beranda.
        $aromaPilihan = Aroma::with('kategori')
            ->where('aktif', 1)
            ->orderByDesc('populer')
            ->orderBy('nama_aroma')
            ->limit(9)
            ->get();

        $hargaMulai = Aroma::where('aktif', 1)->min('harga_per_ml');

        $daftarKategori = KategoriAroma::withCount([
            'aroma as aroma_aktif_count' => fn ($query) => $query->where('aktif', 1),
        ])
            ->orderBy('nama_kategori')
            ->get();

        $ukuranMin = Botol::where('aktif', 1)->min('ukuran_ml') ?? 15;
        $ukuranMaks = Botol::where('aktif', 1)->max('ukuran_ml') ?? 100;

        return view('beranda', compact(
            'aromaPilihan',
            'hargaMulai',
            'daftarKategori',
            'ukuranMin',
            'ukuranMaks'
        ));
    }
}
