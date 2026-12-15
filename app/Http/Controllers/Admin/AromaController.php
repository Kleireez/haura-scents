<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aroma;
use App\Models\KategoriAroma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AromaController extends Controller
{
    private function aturan(): array
    {
        return [
            'id_kategori'  => ['required', 'integer', 'exists:kategori_aroma,id_kategori'],
            'nama_aroma'   => ['required', 'string', 'max:100'],
            'deskripsi'    => ['nullable', 'string', 'max:2000'],
            'ketahanan'    => ['nullable', 'string', 'max:100'],
            'harga_per_ml' => ['required', 'integer', 'min:1'],
            'asal_produk'  => ['nullable', 'string', 'max:100'],
            'status_stok'  => ['required', 'in:tersedia,kosong'],
            'populer'      => ['nullable', 'boolean'],
            'aktif'        => ['nullable', 'boolean'],
            'foto'         => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'hapus_foto'   => ['nullable', 'boolean'],
        ];
    }

    private function pesan(): array
    {
        return [
            'id_kategori.required'  => 'Kategori aroma wajib dipilih.',
            'id_kategori.exists'    => 'Kategori aroma tidak ditemukan.',
            'nama_aroma.required'   => 'Nama aroma wajib diisi.',
            'nama_aroma.max'        => 'Nama aroma maksimal 100 karakter.',
            'harga_per_ml.required' => 'Harga per ml wajib diisi.',
            'harga_per_ml.integer'  => 'Harga per ml harus berupa angka bulat.',
            'harga_per_ml.min'      => 'Harga per ml minimal Rp1.',
            'status_stok.required'  => 'Status stok wajib dipilih.',
            'status_stok.in'        => 'Status stok harus tersedia atau kosong.',
            'foto.image'            => 'Foto aroma harus berupa file gambar.',
            'foto.mimes'            => 'Format foto hanya boleh JPG, JPEG, atau PNG.',
            'foto.max'              => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function index(Request $request)
    {
        $kata = trim((string) $request->query('q', ''));
        $idKategori = (int) $request->query('kategori', 0);
        $stok = (string) $request->query('stok', '');

        $daftarAroma = Aroma::with('kategori')
            ->when($kata !== '', function ($q) use ($kata) {
                $aman = addcslashes($kata, '%_\\');
                $q->where('nama_aroma', 'like', '%' . $aman . '%');
            })
            ->when($idKategori > 0, fn ($q) => $q->where('id_kategori', $idKategori))
            ->when(in_array($stok, ['tersedia', 'kosong'], true), fn ($q) => $q->where('status_stok', $stok))
            ->orderByDesc('aktif')
            ->orderBy('nama_aroma')
            ->paginate(15)
            ->withQueryString();

        $daftarKategori = KategoriAroma::orderBy('nama_kategori')->get();

        return view('admin.aroma.index', compact('daftarAroma', 'daftarKategori', 'kata', 'idKategori', 'stok'));
    }

    public function create()
    {
        $daftarKategori = KategoriAroma::orderBy('nama_kategori')->get();

        return view('admin.aroma.create', compact('daftarKategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('aroma', 'public')
            : null;

        Aroma::create([
            'id_kategori'  => $data['id_kategori'],
            'nama_aroma'   => $data['nama_aroma'],
            'deskripsi'    => $data['deskripsi'] ?? null,
            'ketahanan'    => $data['ketahanan'] ?? null,
            'harga_per_ml' => $data['harga_per_ml'],
            'asal_produk'  => $data['asal_produk'] ?? null,
            'status_stok'  => $data['status_stok'],
            'populer'      => $request->boolean('populer'),
            'aktif'        => $request->boolean('aktif', true),
            'foto'         => $fotoPath,
        ]);

        return redirect()->route('admin.aroma.index')
            ->with('sukses', 'Aroma berhasil ditambahkan.');
    }

    public function edit(Aroma $aroma)
    {
        $daftarKategori = KategoriAroma::orderBy('nama_kategori')->get();

        return view('admin.aroma.edit', compact('aroma', 'daftarKategori'));
    }

    public function update(Request $request, Aroma $aroma)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $fotoPath = $aroma->foto;

        if ($request->boolean('hapus_foto') && $fotoPath) {
            Storage::disk('public')->delete($fotoPath);
            $fotoPath = null;
        }

        if ($request->hasFile('foto')) {
            $baru = $request->file('foto')->store('aroma', 'public');
            if ($fotoPath && $fotoPath !== $baru) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $baru;
        }

        $aroma->update([
            'id_kategori'  => $data['id_kategori'],
            'nama_aroma'   => $data['nama_aroma'],
            'deskripsi'    => $data['deskripsi'] ?? null,
            'ketahanan'    => $data['ketahanan'] ?? null,
            'harga_per_ml' => $data['harga_per_ml'],
            'asal_produk'  => $data['asal_produk'] ?? null,
            'status_stok'  => $data['status_stok'],
            'populer'      => $request->boolean('populer'),
            'aktif'        => $request->boolean('aktif'),
            'foto'         => $fotoPath,
        ]);

        return redirect()->route('admin.aroma.index')
            ->with('sukses', 'Data aroma berhasil diperbarui.');
    }

    public function toggleAktif(Aroma $aroma)
    {
        $aroma->update(['aktif' => ! $aroma->aktif]);

        $pesan = $aroma->aktif ? 'Aroma kembali ditampilkan di katalog.' : 'Aroma disembunyikan dari katalog.';

        return redirect()->route('admin.aroma.index')->with('sukses', $pesan);
    }

    public function destroy(Aroma $aroma)
    {
        if ($aroma->detailTransaksi()->exists()) {
            return redirect()->route('admin.aroma.index')
                ->with('galat', 'Aroma sudah pernah dipakai di transaksi. Gunakan tombol Sembunyikan agar catatan transaksi lama tetap aman.');
        }

        if ($aroma->foto) {
            Storage::disk('public')->delete($aroma->foto);
        }

        $aroma->delete();

        return redirect()->route('admin.aroma.index')
            ->with('sukses', 'Aroma berhasil dihapus.');
    }
}
