<?php

use App\Http\Controllers\AromaController;
use App\Http\Controllers\StatusPesananController;
use App\Http\Controllers\TungguController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute katalog aroma, detail, daftar tunggu, dan cek status - milik Anggota 2
|--------------------------------------------------------------------------
*/
Route::get('/aroma', [AromaController::class, 'index'])->name('aroma.index');
Route::get('/aroma/{aroma}', [AromaController::class, 'show'])->name('aroma.show');
Route::post('/aroma/{aroma}/tunggu', [TungguController::class, 'store'])->name('tunggu.store');

Route::get('/cek-pesanan', [StatusPesananController::class, 'index'])->name('pesanan.cek');
Route::post('/cek-pesanan', [StatusPesananController::class, 'cari'])->name('pesanan.cari');
Route::get('/pesanan/{kode}', [StatusPesananController::class, 'show'])->name('pesanan.show');
