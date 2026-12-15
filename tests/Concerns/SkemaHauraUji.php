<?php

namespace Tests\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait SkemaHauraUji
{
    protected function buatSkemaHaura(): void
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
            $table->string('peran', 20)->default('kasir');
            $table->boolean('aktif')->default(true);
            $table->dateTime('dibuat_pada')->useCurrent();
        });

        Schema::create('kategori_aroma', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 50)->unique();
        });

        Schema::create('aroma', function (Blueprint $table) {
            $table->increments('id_aroma');
            $table->unsignedInteger('id_kategori');
            $table->string('nama_aroma', 100);
            $table->text('deskripsi')->nullable();
            $table->string('ketahanan', 100)->nullable();
            $table->unsignedInteger('harga_per_ml');
            $table->string('asal_produk', 100)->nullable();
            $table->string('status_stok', 20)->default('tersedia');
            $table->boolean('populer')->default(false);
            $table->string('foto', 255)->nullable();
            $table->boolean('aktif')->default(true);
        });

        Schema::create('botol', function (Blueprint $table) {
            $table->increments('id_botol');
            $table->string('nama_botol', 100);
            $table->unsignedInteger('ukuran_ml');
            $table->unsignedInteger('harga_botol')->default(0);
            $table->boolean('aktif')->default(true);
        });

        Schema::create('info_toko', function (Blueprint $table) {
            $table->unsignedTinyInteger('id_toko')->primary();
            $table->string('nama_toko', 100);
            $table->text('alamat')->nullable();
            $table->string('jam_buka', 100)->nullable();
            $table->string('no_whatsapp', 20)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('nama_bank', 30)->nullable();
            $table->string('no_rekening', 30)->nullable();
            $table->string('atas_nama', 100)->nullable();
            $table->string('gambar_qris', 255)->nullable();
        });

        Schema::create('daftar_tunggu_stok', function (Blueprint $table) {
            $table->increments('id_tunggu');
            $table->unsignedInteger('id_aroma');
            $table->string('nama_pembeli', 100);
            $table->string('no_whatsapp', 20);
            $table->dateTime('tanggal_daftar')->useCurrent();
            $table->string('status', 20)->default('menunggu');
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('id_transaksi');
            $table->string('kode_transaksi', 20)->unique();
            $table->string('sumber', 10)->default('web');
            $table->string('nama_pembeli', 100)->nullable();
            $table->string('no_whatsapp', 20)->nullable();
            $table->dateTime('tanggal_transaksi')->useCurrent();
            $table->date('tanggal_ambil')->nullable();
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->unsignedInteger('total_harga')->default(0);
            $table->text('catatan')->nullable();
            $table->unsignedInteger('id_admin')->nullable();
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_transaksi');
            $table->unsignedInteger('id_aroma');
            $table->string('jenis_botol', 20)->default('bawa_sendiri');
            $table->unsignedInteger('id_botol')->nullable();
            $table->unsignedInteger('jumlah_ml');
            $table->unsignedInteger('harga_per_ml');
            $table->unsignedInteger('harga_botol')->default(0);
            $table->unsignedInteger('subtotal');
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_transaksi');
            $table->string('metode', 20);
            $table->unsignedInteger('jumlah_bayar');
            $table->string('status_bayar', 20)->default('menunggu');
            $table->dateTime('batas_waktu')->nullable();
            $table->string('bukti_bayar', 255)->nullable();
            $table->dateTime('waktu_bayar')->nullable();
            $table->unsignedInteger('id_admin_verifikasi')->nullable();
        });

        Schema::create('struk', function (Blueprint $table) {
            $table->increments('id_struk');
            $table->unsignedInteger('id_transaksi')->unique();
            $table->string('nomor_struk', 30)->unique();
            $table->dateTime('tanggal_terbit')->useCurrent();
            $table->unsignedInteger('id_admin')->nullable();
        });
    }
}
