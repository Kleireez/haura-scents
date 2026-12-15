<?php

namespace Database\Seeders;

use App\Models\Aroma;
use App\Models\Botol;
use App\Models\DetailTransaksi;
use App\Models\KategoriAroma;
use Illuminate\Database\Seeder;

/**
 * Katalog parfum refill populer di Indonesia beserta deskripsi notes,
 * keterangan ketahanan, harga per ml, dan pilihan botol toko.
 * Aman dijalankan berulang (memakai updateOrCreate).
 */
class ParfumRefillSeeder extends Seeder
{
    public function run(): void
    {
        // Perbaiki nama kategori jika sempat berubah saat uji coba.
        KategoriAroma::where('nama_kategori', 'like', 'Floral%')
            ->where('nama_kategori', '!=', 'Floral')
            ->update(['nama_kategori' => 'Floral']);

        $petaKategori = [];
        foreach (['Fresh', 'Floral', 'Woody', 'Manis'] as $nama) {
            $petaKategori[$nama] = KategoriAroma::firstOrCreate(['nama_kategori' => $nama])->id_kategori;
        }

        // Botol toko standar parfum refill Indonesia.
        $daftarBotol = [
            ['nama_botol' => 'Botol Spray Kaca 15 ml',  'ukuran_ml' => 15,  'harga_botol' => 5000],
            ['nama_botol' => 'Botol Spray Kaca 30 ml',  'ukuran_ml' => 30,  'harga_botol' => 8000],
            ['nama_botol' => 'Botol Spray Kaca 50 ml',  'ukuran_ml' => 50,  'harga_botol' => 12000],
            ['nama_botol' => 'Botol Spray Kaca 100 ml', 'ukuran_ml' => 100, 'harga_botol' => 18000],
        ];

        foreach ($daftarBotol as $b) {
            Botol::updateOrCreate(
                ['nama_botol' => $b['nama_botol']],
                [
                    'ukuran_ml'   => $b['ukuran_ml'],
                    'harga_botol' => $b['harga_botol'],
                    'aktif'       => true,
                ]
            );
        }

        // Hapus botol contoh lama jika belum dipakai di transaksi.
        Botol::where('nama_botol', 'Botol contoh 30 ml')
            ->whereDoesntHave('detailTransaksi')
            ->delete();

        // 16 aroma parfum refill terlaris di Indonesia (4 per kategori).
        $daftarAroma = [
            // ---------- FRESH ----------
            [
                'kategori'     => 'Fresh',
                'nama_aroma'   => 'Dior Sauvage',
                'deskripsi'    => 'Segar maskulin dan tegas. Diawali Calabrian bergamot dan lada segar, berpadu lavender aromatik, lalu menutup dengan ambroxan dan cedarwood yang tahan lama. Cocok untuk aktivitas harian hingga acara malam.',
                'ketahanan'    => '8-10 jam (tergantung campuran)',
                'harga_per_ml' => 3500,
                'status_stok'  => 'tersedia',
                'populer'      => true,
            ],
            [
                'kategori'     => 'Fresh',
                'nama_aroma'   => 'Bvlgari Aqua',
                'deskripsi'    => 'Segar akuatik seperti angin laut pagi. Perpaduan jeruk mandarin, petitgrain, nuansa laut bersih, dan sentuhan mineral amber. Nyaman dipakai kuliah, kerja, dan cuaca panas.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 2500,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Fresh',
                'nama_aroma'   => 'Dunhill Blue',
                'deskripsi'    => 'Segar ringan dengan sentuhan buah manis tipis. Notes leci, bergamot, daun teratai, dan sea notes dengan dasar musk lembut. Favorit harian yang rapi dan tidak menyengat.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 2500,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Fresh',
                'nama_aroma'   => 'Jo Malone English Pear & Freesia',
                'deskripsi'    => 'Segar elegan khas buah pir matang dan bunga freesia putih, dipadu sentuhan amber, patchouli tipis, dan white musk. Memberi kesan bersih, lembut, dan berkelas untuk unisex maupun wanita.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 3000,
                'status_stok'  => 'tersedia',
                'populer'      => true,
            ],

            // ---------- FLORAL ----------
            [
                'kategori'     => 'Floral',
                'nama_aroma'   => "Victoria's Secret Scandalous",
                'deskripsi'    => 'Floral manis menggoda yang sangat populer. Perpaduan raspberry segar, bunga black peony yang lembut, dan dasar praline manis hangat. Cocok untuk jalan santai hingga acara malam.',
                'ketahanan'    => '7-9 jam (tergantung campuran)',
                'harga_per_ml' => 3000,
                'status_stok'  => 'tersedia',
                'populer'      => true,
            ],
            [
                'kategori'     => 'Floral',
                'nama_aroma'   => "Victoria's Secret Bombshell",
                'deskripsi'    => 'Fruity-floral cerah dan feminin. Aroma markisa, jeruk bali, dan nanas segar bertemu bunga peony serta vanilla orchid yang ceria. Pas dipakai siang hari.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 3000,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Floral',
                'nama_aroma'   => 'Gucci Bloom',
                'deskripsi'    => 'Buket bunga putih murni yang anggun dan dewasa. Dominan melati sambac, sedap malam (tuberose), dan rangoon creeper yang lembut tanpa kesan terlalu manis.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 3000,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Floral',
                'nama_aroma'   => 'Chanel Coco Mademoiselle',
                'deskripsi'    => 'Floral klasik berkelas dengan sentuhan citrus segar. Notes jeruk bergamot, mawar Turki, melati, serta penutup patchouli dan white musk yang elegan untuk acara formal.',
                'ketahanan'    => '8-10 jam (tergantung campuran)',
                'harga_per_ml' => 3500,
                'status_stok'  => 'kosong',
                'populer'      => false,
            ],

            // ---------- WOODY ----------
            [
                'kategori'     => 'Woody',
                'nama_aroma'   => 'Creed Aventus',
                'deskripsi'    => 'Woody fruity berkarisma dan mewah. Diawali nanas segar, bergamot, dan apel, masuk ke birch asap, melati, dan patchouli, lalu menetap dengan oakmoss dan ambergris yang tegas.',
                'ketahanan'    => '8-12 jam (tergantung campuran)',
                'harga_per_ml' => 4000,
                'status_stok'  => 'tersedia',
                'populer'      => true,
            ],
            [
                'kategori'     => 'Woody',
                'nama_aroma'   => 'Le Labo Santal 33',
                'deskripsi'    => 'Woody unik yang tenang dan modern. Perpaduan kayu cendana (sandalwood), cedarwood, kapulaga, papirus, dan sentuhan kulit halus. Unisex dan sangat berkarakter.',
                'ketahanan'    => '8-10 jam (tergantung campuran)',
                'harga_per_ml' => 4000,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Woody',
                'nama_aroma'   => 'Bvlgari Extreme',
                'deskripsi'    => 'Woody aromatik bersih untuk aktivitas kerja. Notes teh hijau, grapefruit, dan bergamot diikuti lada halus, guaiac wood, serta cedarwood yang rapi dan profesional.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 2500,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Woody',
                'nama_aroma'   => 'Oud Wood',
                'deskripsi'    => 'Kayu oud hangat bernuansa timur tengah modern yang halus. Memadukan rosewood, kapulaga, oud lembut, sandalwood, vetiver, dan tonka bean. Mewah untuk malam hari dan acara khusus.',
                'ketahanan'    => '9-12 jam (tergantung campuran)',
                'harga_per_ml' => 4000,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],

            // ---------- MANIS ----------
            [
                'kategori'     => 'Manis',
                'nama_aroma'   => 'Baccarat Rouge 540',
                'deskripsi'    => 'Aroma manis-ambar paling populer dan ikonik. Perpaduan saffron, melati lembut, amberwood, dan sentuhan gula karamel hangat dengan jejak wangi kuat yang mudah dikenali.',
                'ketahanan'    => '10-12 jam (tergantung campuran)',
                'harga_per_ml' => 4000,
                'status_stok'  => 'tersedia',
                'populer'      => true,
            ],
            [
                'kategori'     => 'Manis',
                'nama_aroma'   => 'YSL Black Opium',
                'deskripsi'    => 'Gourmand manis hangat berpadu kopi yang memikat. Notes pir dan bunga jeruk di awal, berlanjut ke kopi espresso dan melati, ditutup vanila manis, cedar, dan patchouli.',
                'ketahanan'    => '8-10 jam (tergantung campuran)',
                'harga_per_ml' => 3500,
                'status_stok'  => 'tersedia',
                'populer'      => true,
            ],
            [
                'kategori'     => 'Manis',
                'nama_aroma'   => 'Vanilla Cake',
                'deskripsi'    => 'Manis lembut seperti kue vanila panggang yang hangat dan menenangkan. Perpaduan vanilla bean, krim susu, karamel ringan, dan musk halus. Cocok dipakai sendiri atau dicampur (mix).',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 2500,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
            [
                'kategori'     => 'Manis',
                'nama_aroma'   => 'Nagita Slavina (Soft Powdery)',
                'deskripsi'    => 'Wangi manis-lembut powdery favorit banyak pembeli refill di Indonesia. Kombinasi buah lembut, bunga putih, nuansa bedak halus, dan vanilla musk yang kalem untuk sehari-hari.',
                'ketahanan'    => '6-8 jam (tergantung campuran)',
                'harga_per_ml' => 2500,
                'status_stok'  => 'tersedia',
                'populer'      => false,
            ],
        ];

        foreach ($daftarAroma as $item) {
            Aroma::updateOrCreate(
                ['nama_aroma' => $item['nama_aroma']],
                [
                    'id_kategori'  => $petaKategori[$item['kategori']],
                    'deskripsi'    => $item['deskripsi'],
                    'ketahanan'    => $item['ketahanan'],
                    'harga_per_ml' => $item['harga_per_ml'],
                    'asal_produk'  => 'Diimpor dari Bandung',
                    'status_stok'  => $item['status_stok'],
                    'populer'      => $item['populer'],
                    'aktif'        => true,
                ]
            );
        }

        // Hapus aroma contoh lama jika belum dipakai di transaksi (agar katalog bersih).
        $aromaContohLama = Aroma::whereIn('nama_aroma', [
            'Aroma Contoh A',
            'Aroma Contoh B',
            'Aroma Contoh C',
        ])->get();

        foreach ($aromaContohLama as $lama) {
            if (! DetailTransaksi::where('id_aroma', $lama->id_aroma)->exists()) {
                $lama->delete();
            } else {
                $lama->update(['aktif' => false]);
            }
        }

        $this->command?->info('ParfumRefillSeeder selesai: 4 kategori, 4 botol, dan 16 aroma refill Indonesia masuk katalog.');
    }
}
