<?php

use App\Http\Controllers\Admin\AromaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BotolController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute panel admin (kasir & pemilik) - milik Anggota 3
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori', KategoriController::class)->except('show');

        Route::resource('aroma', AromaController::class)->except('show');
        Route::patch('aroma/{aroma}/aktif', [AromaController::class, 'toggleAktif'])->name('aroma.aktif');

        Route::resource('botol', BotolController::class)->except('show');
        Route::patch('botol/{botol}/aktif', [BotolController::class, 'toggleAktif'])->name('botol.aktif');
    });
});
