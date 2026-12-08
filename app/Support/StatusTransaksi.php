<?php

namespace App\Support;

/**
 * Label dan warna badge status transaksi, pembayaran, dan metode bayar
 * agar konsisten di seluruh halaman pembeli dan admin.
 */
class StatusTransaksi
{
    public const LABEL = [
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'diproses'            => 'Diproses',
        'siap_diambil'        => 'Siap diambil',
        'selesai'             => 'Selesai',
        'dibatalkan'          => 'Dibatalkan',
    ];

    public const BADGE = [
        'menunggu_pembayaran' => 'text-bg-warning',
        'diproses'            => 'text-bg-info',
        'siap_diambil'        => 'text-bg-primary',
        'selesai'             => 'text-bg-success',
        'dibatalkan'          => 'text-bg-secondary',
    ];

    public const LABEL_BAYAR = [
        'menunggu'    => 'Menunggu',
        'berhasil'    => 'Berhasil',
        'kedaluwarsa' => 'Kedaluwarsa',
        'gagal'       => 'Gagal',
    ];

    public const BADGE_BAYAR = [
        'menunggu'    => 'text-bg-warning',
        'berhasil'    => 'text-bg-success',
        'kedaluwarsa' => 'text-bg-secondary',
        'gagal'       => 'text-bg-danger',
    ];

    public const METODE_BAYAR = [
        'qris'          => 'QRIS',
        'transfer_bank' => 'Transfer Bank',
        'tunai'         => 'Tunai di Toko',
    ];

    public static function label(?string $status): string
    {
        return self::LABEL[$status] ?? (string) $status;
    }

    public static function badge(?string $status): string
    {
        return self::BADGE[$status] ?? 'text-bg-light';
    }

    public static function labelBayar(?string $status): string
    {
        return self::LABEL_BAYAR[$status] ?? (string) $status;
    }

    public static function badgeBayar(?string $status): string
    {
        return self::BADGE_BAYAR[$status] ?? 'text-bg-light';
    }

    public static function labelMetode(?string $metode): string
    {
        return self::METODE_BAYAR[$metode] ?? (string) $metode;
    }
}
