<?php

namespace App\Http\Controllers;

use App\Models\Aroma;
use App\Models\DaftarTungguStok;
use Illuminate\Http\Request;

class TungguController extends Controller
{
    /** Simpan pendaftaran pembeli ke daftar tunggu untuk aroma yang stoknya kosong. */
    public function store(Request $request, Aroma $aroma)
    {
        abort_unless($aroma->aktif, 404);

        if ($aroma->status_stok !== 'kosong') {
            return redirect()->route('aroma.show', $aroma)
                ->with('galat', 'Aroma ini sedang tersedia dan bisa langsung dipesan.');
        }

        $data = $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:100'],
            'no_whatsapp'  => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
        ], [
            'nama_pembeli.required' => 'Nama wajib diisi.',
            'nama_pembeli.max'      => 'Nama maksimal 100 karakter.',
            'no_whatsapp.required'  => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.min'       => 'Nomor WhatsApp minimal 8 karakter.',
            'no_whatsapp.max'       => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_whatsapp.regex'     => 'Format nomor WhatsApp hanya boleh berisi angka, +, -, spasi, atau tanda kurung.',
        ]);

        DaftarTungguStok::create([
            'id_aroma'       => $aroma->id_aroma,
            'nama_pembeli'   => trim($data['nama_pembeli']),
            'no_whatsapp'    => trim($data['no_whatsapp']),
            'tanggal_daftar' => now(),
            'status'         => 'menunggu',
        ]);

        return redirect()->route('aroma.show', $aroma)
            ->with('sukses', 'Anda berhasil masuk daftar tunggu. Penjual akan mengabari via WhatsApp saat stok tersedia kembali.');
    }
}
