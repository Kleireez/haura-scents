<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Botol;
use Illuminate\Http\Request;

class BotolController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_botol'  => ['required', 'string', 'max:100'],
            'ukuran_ml'   => ['required', 'integer', 'min:1', 'max:5000'],
            'harga_botol' => ['required', 'integer', 'min:0'],
            'aktif'       => ['nullable', 'boolean'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nama_botol.required'  => 'Nama botol wajib diisi.',
            'nama_botol.max'       => 'Nama botol maksimal 100 karakter.',
            'ukuran_ml.required'   => 'Ukuran ml wajib diisi.',
            'ukuran_ml.integer'    => 'Ukuran ml harus berupa angka bulat.',
            'ukuran_ml.min'        => 'Ukuran botol minimal 1 ml.',
            'harga_botol.required' => 'Harga botol wajib diisi.',
            'harga_botol.integer'  => 'Harga botol harus berupa angka bulat.',
            'harga_botol.min'      => 'Harga botol tidak boleh negatif.',
        ];
    }

    public function index()
    {
        $daftarBotol = Botol::orderByDesc('aktif')
            ->orderBy('ukuran_ml')
            ->orderBy('nama_botol')
            ->get();

        return view('admin.botol.index', compact('daftarBotol'));
    }

    public function create()
    {
        return view('admin.botol.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        Botol::create([
            'nama_botol'  => $data['nama_botol'],
            'ukuran_ml'   => $data['ukuran_ml'],
            'harga_botol' => $data['harga_botol'],
            'aktif'       => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin.botol.index')
            ->with('sukses', 'Botol berhasil ditambahkan.');
    }

    public function edit(Botol $botol)
    {
        return view('admin.botol.edit', compact('botol'));
    }

    public function update(Request $request, Botol $botol)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        $botol->update([
            'nama_botol'  => $data['nama_botol'],
            'ukuran_ml'   => $data['ukuran_ml'],
            'harga_botol' => $data['harga_botol'],
            'aktif'       => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.botol.index')
            ->with('sukses', 'Data botol berhasil diperbarui.');
    }

    public function toggleAktif(Botol $botol)
    {
        $botol->update(['aktif' => ! $botol->aktif]);

        $pesan = $botol->aktif ? 'Botol diaktifkan kembali.' : 'Botol disembunyikan dari pilihan pesanan.';

        return redirect()->route('admin.botol.index')->with('sukses', $pesan);
    }

    public function destroy(Botol $botol)
    {
        if ($botol->detailTransaksi()->exists()) {
            return redirect()->route('admin.botol.index')
                ->with('galat', 'Botol sudah dipakai pada transaksi. Gunakan tombol Sembunyikan.');
        }

        $botol->delete();

        return redirect()->route('admin.botol.index')
            ->with('sukses', 'Botol berhasil dihapus.');
    }
}
