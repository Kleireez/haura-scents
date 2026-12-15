<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InfoToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function edit()
    {
        $infoToko = InfoToko::ambil() ?? new InfoToko(['id_toko' => 1]);

        return view('admin.toko.edit', compact('infoToko'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_toko'   => ['required', 'string', 'max:100'],
            'alamat'      => ['nullable', 'string', 'max:1000'],
            'jam_buka'    => ['nullable', 'string', 'max:100'],
            'no_whatsapp' => ['nullable', 'string', 'max:20'],
            'deskripsi'   => ['nullable', 'string', 'max:2000'],
            'nama_bank'   => ['nullable', 'string', 'max:30'],
            'no_rekening' => ['nullable', 'string', 'max:30'],
            'atas_nama'   => ['nullable', 'string', 'max:100'],
            'gambar_qris' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'hapus_qris'  => ['nullable', 'boolean'],
        ], [
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'nama_toko.max'      => 'Nama toko maksimal 100 karakter.',
            'gambar_qris.image'  => 'File QRIS harus berupa gambar.',
            'gambar_qris.mimes'  => 'Format QRIS hanya boleh JPG, JPEG, atau PNG.',
            'gambar_qris.max'    => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        $infoToko = InfoToko::ambil();
        $qrisPath = $infoToko?->gambar_qris;

        if ($request->boolean('hapus_qris') && $qrisPath) {
            Storage::disk('public')->delete($qrisPath);
            $qrisPath = null;
        }

        if ($request->hasFile('gambar_qris')) {
            $baru = $request->file('gambar_qris')->store('toko', 'public');
            if ($qrisPath && $qrisPath !== $baru) {
                Storage::disk('public')->delete($qrisPath);
            }
            $qrisPath = $baru;
        }

        InfoToko::updateOrCreate(
            ['id_toko' => 1],
            [
                'nama_toko'   => $data['nama_toko'],
                'alamat'      => $data['alamat'] ?? null,
                'jam_buka'    => $data['jam_buka'] ?? null,
                'no_whatsapp' => $data['no_whatsapp'] ?? null,
                'deskripsi'   => $data['deskripsi'] ?? null,
                'nama_bank'   => $data['nama_bank'] ?? null,
                'no_rekening' => $data['no_rekening'] ?? null,
                'atas_nama'   => $data['atas_nama'] ?? null,
                'gambar_qris' => $qrisPath,
            ]
        );

        return redirect()->route('admin.toko.edit')
            ->with('sukses', 'Informasi toko dan tujuan pembayaran berhasil diperbarui.');
    }
}
