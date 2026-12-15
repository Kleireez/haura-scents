<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aroma;
use App\Models\Botol;
use App\Services\TransaksiService;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function create()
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

        return view('admin.penjualan.create', compact('daftarAroma', 'daftarBotol'));
    }

    /** Catat penjualan langsung di toko memakai TransaksiService::buat($data, 'toko'). */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pembeli'       => ['nullable', 'string', 'max:100'],
            'no_whatsapp'        => ['nullable', 'string', 'max:20'],
            'catatan'            => ['nullable', 'string', 'max:1000'],
            'metode_bayar'       => ['required', 'in:tunai,qris,transfer_bank'],
            'item'               => ['required', 'array', 'min:1'],
            'item.*.id_aroma'    => ['required', 'integer'],
            'item.*.jumlah_ml'   => ['required', 'integer', 'min:1', 'max:1000'],
            'item.*.jenis_botol' => ['required', 'in:bawa_sendiri,dari_toko'],
            'item.*.id_botol'    => ['nullable', 'integer', 'required_if:item.*.jenis_botol,dari_toko'],
        ], [
            'metode_bayar.required'       => 'Pilih metode pembayaran.',
            'metode_bayar.in'             => 'Metode pembayaran tidak valid.',
            'item.required'               => 'Pilih minimal satu aroma.',
            'item.min'                    => 'Pilih minimal satu aroma.',
            'item.*.id_aroma.required'    => 'Pilih aroma pada setiap baris.',
            'item.*.jumlah_ml.required'   => 'Jumlah ml wajib diisi.',
            'item.*.jumlah_ml.min'        => 'Jumlah ml minimal 1 ml.',
            'item.*.jenis_botol.required' => 'Pilih jenis botol.',
            'item.*.id_botol.required_if' => 'Pilih botol toko jika memakai botol dari toko.',
        ]);

        $validated['id_admin'] = (int) auth('admin')->id();
        $transaksi = TransaksiService::buat($validated, 'toko');

        return redirect()
            ->route('admin.pesanan.struk', $transaksi)
            ->with('sukses', 'Penjualan toko berhasil dicatat dengan kode ' . $transaksi->kode_transaksi . '.');
    }
}
