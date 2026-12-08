<?php

use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute pemesanan dan pembayaran pembeli (tanpa login) - milik Anggota 1
|--------------------------------------------------------------------------
*/
Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');
Route::post('/pesan', [PesananController::class, 'store'])->name('pesan.store');
Route::get('/pesanan/{kode}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
Route::post('/pesanan/{kode}/bayar', [PesananController::class, 'unggahBukti'])->name('pesanan.bukti');
