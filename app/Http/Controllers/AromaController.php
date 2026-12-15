<?php

namespace App\Http\Controllers;

use App\Models\Aroma;
use App\Models\Botol;
use App\Models\InfoToko;
use App\Models\KategoriAroma;
use Illuminate\Http\Request;

class AromaController extends Controller
{
    /** Katalog: hanya aroma aktif, dengan pencarian nama, filter kategori/stok/harga/populer, dan urutan. */
    public function index(Request $request)
    {
        $kata = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $idKategori = (int) $request->query('kategori', 0);
        $stok = (string) $request->query('stok', '');
        $harga = (string) $request->query('harga', '');
        $populer = $request->boolean('populer');
        $urut = (string) $request->query('urut', 'populer');

        $query = Aroma::with('kategori')
            ->where('aktif', 1)
            ->when($kata !== '', function ($q) use ($kata) {
                $aman = addcslashes($kata, '%_\\');
                $q->where('nama_aroma', 'like', '%' . $aman . '%');
            })
            ->when($idKategori > 0, fn ($q) => $q->where('id_kategori', $idKategori))
            ->when(in_array($stok, ['tersedia', 'kosong'], true), fn ($q) => $q->where('status_stok', $stok))
            ->when($harga === 'low', fn ($q) => $q->where('harga_per_ml', '<=', 3500))
            ->when($harga === 'high', fn ($q) => $q->where('harga_per_ml', '>', 3500))
            ->when($populer, fn ($q) => $q->where('populer', 1));

        if ($urut === 'termurah') {
            $query->orderBy('harga_per_ml')->orderBy('nama_aroma');
        } elseif ($urut === 'termahal') {
            $query->orderByDesc('harga_per_ml')->orderBy('nama_aroma');
        } else {
            $query->orderByDesc('populer')->orderBy('nama_aroma');
        }

        $daftarAroma = $query->paginate(12)->withQueryString();
        $daftarKategori = KategoriAroma::withCount([
            'aroma as aroma_aktif_count' => fn ($q) => $q->where('aktif', 1),
        ])->orderBy('nama_kategori')->get();

        $ukuranMin = Botol::where('aktif', 1)->min('ukuran_ml') ?? 15;
        $ukuranMaks = Botol::where('aktif', 1)->max('ukuran_ml') ?? 100;

        return view('pembeli.katalog', compact(
            'daftarAroma',
            'daftarKategori',
            'kata',
            'idKategori',
            'stok',
            'harga',
            'populer',
            'urut',
            'ukuranMin',
            'ukuranMaks'
        ));
    }

    /** Detail satu aroma + link WhatsApp penjual. */
    public function show(Aroma $aroma)
    {
        abort_unless($aroma->aktif, 404);

        $aroma->load('kategori');
        $toko = InfoToko::ambil();
        $teks = 'Halo, saya mau tanya rekomendasi atau campuran (mix) untuk aroma ' . $aroma->nama_aroma . '.';

        return view('pembeli.detail', [
            'aroma'  => $aroma,
            'toko'   => $toko,
            'linkWa' => $toko?->linkWhatsapp($teks),
        ]);
    }
}
