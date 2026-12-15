<?php

use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute pemesanan, pembayaran pembeli, dan pengelolaan pesanan admin - Anggota 1
|--------------------------------------------------------------------------
*/
Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');
Route::post('/pesan', [PesananController::class, 'store'])->name('pesan.store');
Route::get('/pesanan/{kode}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
Route::post('/pesanan/{kode}/bayar', [PesananController::class, 'unggahBukti'])->name('pesanan.bukti');

Route::prefix('admin')->middleware('auth:admin')->name('admin.')->group(function () {
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{transaksi}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{transaksi}/verifikasi', [AdminPesananController::class, 'verifikasiPembayaran'])->name('pesanan.verifikasi');
    Route::patch('/pesanan/{transaksi}/status', [AdminPesananController::class, 'ubahStatus'])->name('pesanan.status');
    Route::get('/pesanan/{transaksi}/struk', [AdminPesananController::class, 'struk'])->name('pesanan.struk');
});
