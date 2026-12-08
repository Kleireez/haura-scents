<?php

namespace App\Services;

use App\Models\Aroma;
use App\Models\Botol;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use App\Models\Struk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    /** Batas waktu pembayaran QRIS dan transfer bank dalam jam. */
    public const BATAS_BAYAR_JAM = 24;

    private const SUMBER_VALID = ['web', 'toko'];
    private const METODE_VALID = ['qris', 'transfer_bank', 'tunai'];
    private const KARAKTER_KODE = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Buat transaksi baru beserta detail, pembayaran, dan struk (untuk penjualan di toko).
     * Total dan subtotal selalu dihitung ulang di server dari harga saat ini.
     *
     * @param  array{
     *     nama_pembeli?: ?string,
     *     no_whatsapp?: ?string,
     *     tanggal_ambil?: ?string,
     *     catatan?: ?string,
     *     metode_bayar: string,
     *     id_admin?: ?int,
     *     item: array<int, array{
     *         id_aroma: int|string,
     *         jumlah_ml: int|string,
     *         jenis_botol: string,
     *         id_botol?: int|string|null
     *     }>
     * }  $data
     */
    public static function buat(array $data, string $sumber): Transaksi
    {
        if (! in_array($sumber, self::SUMBER_VALID, true)) {
            throw ValidationException::withMessages([
                'sumber' => 'Sumber transaksi tidak valid.',
            ]);
        }

        $metode = $data['metode_bayar'] ?? '';
        if (! in_array($metode, self::METODE_VALID, true)) {
            throw ValidationException::withMessages([
                'metode_bayar' => 'Pilih metode pembayaran yang tersedia.',
            ]);
        }

        $namaPembeli = isset($data['nama_pembeli']) ? trim((string) $data['nama_pembeli']) : null;
        $noWhatsapp = isset($data['no_whatsapp']) ? trim((string) $data['no_whatsapp']) : null;

        if ($sumber === 'web') {
            $errors = [];
            if ($namaPembeli === null || $namaPembeli === '') {
                $errors['nama_pembeli'] = 'Nama pembeli wajib diisi.';
            }
            if ($noWhatsapp === null || $noWhatsapp === '') {
                $errors['no_whatsapp'] = 'Nomor WhatsApp wajib diisi untuk pesanan web.';
            }
            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        }

        $daftarItem = $data['item'] ?? [];
        if (! is_array($daftarItem) || $daftarItem === []) {
            throw ValidationException::withMessages([
                'item' => 'Pilih minimal satu aroma untuk dipesan.',
            ]);
        }

        return DB::transaction(function () use ($data, $sumber, $metode, $namaPembeli, $noWhatsapp, $daftarItem): Transaksi {
            $barisDetail = self::hitungDetail($daftarItem);
            $totalHarga = array_sum(array_column($barisDetail, 'subtotal'));

            $sekarang = now();
            $idAdmin = isset($data['id_admin']) ? (int) $data['id_admin'] : null;

            if ($sumber === 'toko') {
                $statusTransaksi = 'selesai';
                $statusBayar = 'berhasil';
                $batasWaktu = null;
                $waktuBayar = $sekarang;
                $idAdminVerifikasi = $idAdmin;
            } elseif ($metode === 'tunai') {
                $statusTransaksi = 'diproses';
                $statusBayar = 'menunggu';
                $batasWaktu = null;
                $waktuBayar = null;
                $idAdminVerifikasi = null;
            } else {
                $statusTransaksi = 'menunggu_pembayaran';
                $statusBayar = 'menunggu';
                $batasWaktu = $sekarang->copy()->addHours(self::BATAS_BAYAR_JAM);
                $waktuBayar = null;
                $idAdminVerifikasi = null;
            }

            $transaksi = Transaksi::create([
                'kode_transaksi'    => self::buatKodeTransaksi(),
                'sumber'            => $sumber,
                'nama_pembeli'      => $namaPembeli !== '' ? $namaPembeli : null,
                'no_whatsapp'       => $noWhatsapp !== '' ? $noWhatsapp : null,
                'tanggal_transaksi' => $sekarang,
                'tanggal_ambil'     => ! empty($data['tanggal_ambil']) ? $data['tanggal_ambil'] : null,
                'status'            => $statusTransaksi,
                'total_harga'       => $totalHarga,
                'catatan'           => isset($data['catatan']) && trim((string) $data['catatan']) !== ''
                    ? trim((string) $data['catatan'])
                    : null,
                'id_admin'          => $idAdmin,
            ]);

            foreach ($barisDetail as $baris) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    ...$baris,
                ]);
            }

            Pembayaran::create([
                'id_transaksi'        => $transaksi->id_transaksi,
                'metode'              => $metode,
                'jumlah_bayar'        => $totalHarga,
                'status_bayar'        => $statusBayar,
                'batas_waktu'         => $batasWaktu,
                'bukti_bayar'         => null,
                'waktu_bayar'         => $waktuBayar,
                'id_admin_verifikasi' => $idAdminVerifikasi,
            ]);

            if ($sumber === 'toko') {
                self::terbitkanStruk($transaksi, $idAdmin);
            }

            return $transaksi->load(['detail.aroma', 'detail.botol', 'pembayaran', 'struk']);
        });
    }

    /**
     * Terbitkan struk untuk transaksi (1 transaksi = 1 struk, aman dipanggil berulang).
     */
    public static function terbitkanStruk(Transaksi $transaksi, ?int $idAdmin = null): Struk
    {
        $ada = Struk::where('id_transaksi', $transaksi->id_transaksi)->first();
        if ($ada) {
            return $ada;
        }

        return Struk::create([
            'id_transaksi'   => $transaksi->id_transaksi,
            'nomor_struk'    => self::buatNomorStruk(),
            'tanggal_terbit' => now(),
            'id_admin'       => $idAdmin,
        ]);
    }

    /**
     * Validasi item terhadap database dan hitung subtotal di server.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function hitungDetail(array $daftarItem): array
    {
        $idAromaList = collect($daftarItem)->pluck('id_aroma')->filter()->unique()->all();
        $idBotolList = collect($daftarItem)->pluck('id_botol')->filter()->unique()->all();

        $petaAroma = Aroma::whereIn('id_aroma', $idAromaList)->get()->keyBy('id_aroma');
        $petaBotol = $idBotolList !== []
            ? Botol::whereIn('id_botol', $idBotolList)->get()->keyBy('id_botol')
            : collect();

        $hasil = [];
        $errors = [];

        foreach ($daftarItem as $index => $item) {
            $idAroma = (int) ($item['id_aroma'] ?? 0);
            $jumlahMl = (int) ($item['jumlah_ml'] ?? 0);
            $jenisBotol = (string) ($item['jenis_botol'] ?? 'bawa_sendiri');

            /** @var Aroma|null $aroma */
            $aroma = $petaAroma->get($idAroma);
            if (! $aroma || ! $aroma->aktif) {
                $errors["item.{$index}.id_aroma"] = 'Aroma yang dipilih tidak ditemukan atau tidak aktif.';
                continue;
            }
            if ($aroma->status_stok !== 'tersedia') {
                $errors["item.{$index}.id_aroma"] = "Stok aroma {$aroma->nama_aroma} sedang kosong dan tidak bisa dipesan.";
                continue;
            }
            if ($jumlahMl < 1) {
                $errors["item.{$index}.jumlah_ml"] = 'Jumlah ml minimal 1.';
                continue;
            }
            if (! in_array($jenisBotol, ['bawa_sendiri', 'dari_toko'], true)) {
                $errors["item.{$index}.jenis_botol"] = 'Pilih jenis botol yang valid.';
                continue;
            }

            $idBotol = null;
            $hargaBotol = 0;

            if ($jenisBotol === 'dari_toko') {
                $idBotolInput = (int) ($item['id_botol'] ?? 0);
                /** @var Botol|null $botol */
                $botol = $petaBotol->get($idBotolInput);
                if (! $botol || ! $botol->aktif) {
                    $errors["item.{$index}.id_botol"] = 'Pilih botol toko yang tersedia.';
                    continue;
                }
                $idBotol = $botol->id_botol;
                $hargaBotol = (int) $botol->harga_botol;
            }

            $hargaPerMl = (int) $aroma->harga_per_ml;
            $subtotal = ($jumlahMl * $hargaPerMl) + $hargaBotol;

            $hasil[] = [
                'id_aroma'     => $aroma->id_aroma,
                'jenis_botol'  => $jenisBotol,
                'id_botol'     => $idBotol,
                'jumlah_ml'    => $jumlahMl,
                'harga_per_ml' => $hargaPerMl,
                'harga_botol'  => $hargaBotol,
                'subtotal'     => $subtotal,
            ];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $hasil;
    }

    private static function buatKodeTransaksi(): string
    {
        do {
            $kode = 'HS-' . self::kodeAcak(6);
        } while (Transaksi::where('kode_transaksi', $kode)->exists());

        return $kode;
    }

    private static function buatNomorStruk(): string
    {
        $tanggal = now()->format('Ymd');

        do {
            $nomor = 'STR-' . $tanggal . '-' . self::kodeAcak(4);
        } while (Struk::where('nomor_struk', $nomor)->exists());

        return $nomor;
    }

    private static function kodeAcak(int $panjang): string
    {
        $maks = strlen(self::KARAKTER_KODE) - 1;
        $hasil = '';

        for ($i = 0; $i < $panjang; $i++) {
            $hasil .= self::KARAKTER_KODE[random_int(0, $maks)];
        }

        return $hasil;
    }
}
