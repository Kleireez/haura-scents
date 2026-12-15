<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\InfoToko;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Semua data di sini hanyalah CONTOH / placeholder.
 * Seeder memakai firstOrCreate, jadi aman dijalankan berulang
 * dan tidak menimpa data yang sudah diubah lewat admin atau SQL.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori, botol, dan katalog parfum refill populer Indonesia
        $this->call(ParfumRefillSeeder::class);

        // 2. Info toko (placeholder, isi asli lewat admin atau tabel info_toko)
        InfoToko::firstOrCreate(
            ['id_toko' => 1],
            [
                'nama_toko'   => '[Nama Toko]',
                'alamat'      => '[Alamat]',
                'jam_buka'    => '[Jam buka]',
                'no_whatsapp' => '[Nomor WhatsApp]',
            ]
        );

        // 3. Akun admin sementara (password di-hash)
        Admin::firstOrCreate(
            ['username' => 'pemilik'],
            [
                'nama'          => 'Pemilik',
                'password_hash' => Hash::make('GantiPasswordIni123'),
                'peran'         => 'pemilik',
            ]
        );

        $this->command?->info('Seeder selesai.');
        $this->command?->warn('Admin sementara -> username: pemilik | password: GantiPasswordIni123 (segera ganti).');
    }
}
