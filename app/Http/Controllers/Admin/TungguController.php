<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DaftarTungguStok;
use Illuminate\Http\Request;

class TungguController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');

        $daftarTunggu = DaftarTungguStok::with('aroma')
            ->when(in_array($status, ['menunggu', 'sudah_dikabari'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->orderByDesc('id_tunggu')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tunggu.index', compact('daftarTunggu', 'status'));
    }

    public function kabari(DaftarTungguStok $tunggu)
    {
        $tunggu->update(['status' => 'sudah_dikabari']);

        return redirect()->route('admin.tunggu.index')
            ->with('sukses', 'Pembeli ' . $tunggu->nama_pembeli . ' ditandai sudah dikabari.');
    }
}
