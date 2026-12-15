<?php

namespace Tests\Feature;

use App\Models\Aroma;
use App\Models\Botol;
use App\Models\InfoToko;
use App\Models\KategoriAroma;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PesananTahap4Test extends TestCase
{
    private Aroma $aromaTersedia;
    private Aroma $aromaKosong;
    private Botol $botolToko;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buatSkemaUji();

        $kategori = KategoriAroma::create(['nama_kategori' => 'Fresh']);

        $this->aromaTersedia = Aroma::create([
            'id_kategori'  => $kategori->id_kategori,
            'nama_aroma'   => 'Aroma Uji A',
            'harga_per_ml' => 3000,
            'status_stok'  => 'tersedia',
            'populer'      => true,
            'aktif'        => true,
        ]);

        $this->aromaKosong = Aroma::create([
            'id_kategori'  => $kategori->id_kategori,
            'nama_aroma'   => 'Aroma Kosong',
            'harga_per_ml' => 4000,
            'status_stok'  => 'kosong',
            'populer'      => false,
            'aktif'        => true,
        ]);

        $this->botolToko = Botol::create([
            'nama_botol'  => 'Botol Kaca 30ml',
            'ukuran_ml'   => 30,
            'harga_botol' => 5000,
            'aktif'       => true,
        ]);

        InfoToko::create([
            'id_toko'     => 1,
            'nama_toko'   => 'Haura Scents',
            'alamat'      => 'Jl. Contoh 1',
            'jam_buka'    => '09.00 - 21.00',
            'no_whatsapp' => '081234567890',
            'nama_bank'   => 'BCA',
            'no_rekening' => '1234567890',
            'atas_nama'   => 'Haura Scents',
        ]);
    }

    public function test_beranda_dan_info_toko_tampil_dengan_baik(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Koleksi Parfum Refill')
            ->assertSee('Aroma Uji A');

        $this->get(route('toko'))
            ->assertOk()
            ->assertSee('Info &amp; Lokasi Toko', false)
            ->assertSee('Haura Scents');
    }

    public function test_form_pesan_tampil_dan_hanya_menampilkan_aroma_tersedia(): void
    {
        $response = $this->get(route('pesan.create', ['aroma' => $this->aromaTersedia->id_aroma]));

        $response->assertOk();
        $response->assertSee('Aroma Uji A');
        $response->assertDontSee('Aroma Kosong');
    }

    public function test_pesan_web_qris_menghitung_harga_di_server_dan_menyalin_snapshot(): void
    {
        $response = $this->post(route('pesan.store'), [
            'nama_pembeli' => 'Rina',
            'no_whatsapp'  => '081234567890',
            'catatan'      => 'Minta mix lembut',
            'metode_bayar' => 'qris',
            'item'         => [
                [
                    'id_aroma'    => $this->aromaTersedia->id_aroma,
                    'jumlah_ml'   => 20,
                    'jenis_botol' => 'bawa_sendiri',
                    'id_botol'    => $this->botolToko->id_botol, // harus diabaikan karena bawa_sendiri
                ],
                [
                    'id_aroma'    => $this->aromaTersedia->id_aroma,
                    'jumlah_ml'   => 30,
                    'jenis_botol' => 'dari_toko',
                    'id_botol'    => $this->botolToko->id_botol,
                ],
            ],
        ]);

        $transaksi = Transaksi::with(['detail', 'pembayaran'])->first();
        $this->assertNotNull($transaksi);
        $response->assertRedirect(route('pesanan.bayar', $transaksi->kode_transaksi));

        // 20*3000 + 0 = 60000; 30*3000 + 5000 = 95000; total = 155000
        $this->assertSame(155000, $transaksi->total_harga);
        $this->assertSame('web', $transaksi->sumber);
        $this->assertSame('menunggu_pembayaran', $transaksi->status);
        $this->assertStringStartsWith('HS-', $transaksi->kode_transaksi);

        $detailBawaSendiri = $transaksi->detail->firstWhere('jenis_botol', 'bawa_sendiri');
        $this->assertNull($detailBawaSendiri->id_botol);
        $this->assertSame(0, $detailBawaSendiri->harga_botol);
        $this->assertSame(60000, $detailBawaSendiri->subtotal);

        $pembayaran = $transaksi->pembayaran->first();
        $this->assertSame('qris', $pembayaran->metode);
        $this->assertSame('menunggu', $pembayaran->status_bayar);
        $this->assertSame(155000, $pembayaran->jumlah_bayar);
        $this->assertNotNull($pembayaran->batas_waktu);

        // Ubah harga master: detail transaksi lama tidak ikut berubah
        $this->aromaTersedia->update(['harga_per_ml' => 9999]);
        $this->assertSame(3000, $detailBawaSendiri->fresh()->harga_per_ml);
    }

    public function test_pesan_web_tunai_langsung_diproses_tanpa_batas_waktu(): void
    {
        $transaksi = TransaksiService::buat([
            'nama_pembeli' => 'Budi',
            'no_whatsapp'  => '081200001111',
            'metode_bayar' => 'tunai',
            'item'         => [[
                'id_aroma'    => $this->aromaTersedia->id_aroma,
                'jumlah_ml'   => 10,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'web');

        $this->assertSame('diproses', $transaksi->status);
        $this->assertSame('menunggu', $transaksi->pembayaran->first()->status_bayar);
        $this->assertNull($transaksi->pembayaran->first()->batas_waktu);
    }

    public function test_penjualan_toko_langsung_selesai_dan_menerbitkan_struk(): void
    {
        $transaksi = TransaksiService::buat([
            'metode_bayar' => 'tunai',
            'item'         => [[
                'id_aroma'    => $this->aromaTersedia->id_aroma,
                'jumlah_ml'   => 15,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'toko');

        $this->assertSame('toko', $transaksi->sumber);
        $this->assertSame('selesai', $transaksi->status);
        $this->assertSame(45000, $transaksi->total_harga);
        $this->assertSame('berhasil', $transaksi->pembayaran->first()->status_bayar);
        $this->assertNotNull($transaksi->struk);
        $this->assertStringStartsWith('STR-', $transaksi->struk->nomor_struk);
    }

    public function test_aroma_kosong_tidak_bisa_dipesan(): void
    {
        $this->expectException(ValidationException::class);

        TransaksiService::buat([
            'nama_pembeli' => 'Dina',
            'no_whatsapp'  => '081234567890',
            'metode_bayar' => 'qris',
            'item'         => [[
                'id_aroma'    => $this->aromaKosong->id_aroma,
                'jumlah_ml'   => 10,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'web');
    }

    public function test_unggah_bukti_bayar_gambar_berhasil_dan_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');

        $transaksi = TransaksiService::buat([
            'nama_pembeli' => 'Siti',
            'no_whatsapp'  => '081234567890',
            'metode_bayar' => 'transfer_bank',
            'item'         => [[
                'id_aroma'    => $this->aromaTersedia->id_aroma,
                'jumlah_ml'   => 10,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'web');

        $this->get(route('pesanan.bayar', $transaksi->kode_transaksi))
            ->assertOk()
            ->assertSee($transaksi->kode_transaksi)
            ->assertSee('1234567890');

        // Tolak file bukan gambar
        $this->post(route('pesanan.bukti', $transaksi->kode_transaksi), [
            'bukti_bayar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('bukti_bayar');

        // Terima PNG valid <= 2 MB (minimal 1x1 PNG tanpa bergantung pada GD)
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fileValid = UploadedFile::fake()->createWithContent('bukti.png', $pngBytes);

        $this->post(route('pesanan.bukti', $transaksi->kode_transaksi), [
            'bukti_bayar' => $fileValid,
        ])->assertRedirect(route('pesanan.bayar', $transaksi->kode_transaksi))
            ->assertSessionHas('sukses');

        $buktiPath = $transaksi->pembayaran()->first()->bukti_bayar;
        $this->assertNotNull($buktiPath);
        Storage::disk('public')->assertExists($buktiPath);
    }

    public function test_unggah_bukti_ditolak_jika_melewati_batas_waktu(): void
    {
        Storage::fake('public');

        $transaksi = TransaksiService::buat([
            'nama_pembeli' => 'Tono',
            'no_whatsapp'  => '081234567890',
            'metode_bayar' => 'qris',
            'item'         => [[
                'id_aroma'    => $this->aromaTersedia->id_aroma,
                'jumlah_ml'   => 10,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'web');

        $transaksi->pembayaran()->update(['batas_waktu' => now()->subMinute()]);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->post(route('pesanan.bukti', $transaksi->kode_transaksi), [
            'bukti_bayar' => UploadedFile::fake()->createWithContent('telat.png', $pngBytes),
        ])->assertSessionHas('galat');

        $this->assertSame('kedaluwarsa', $transaksi->pembayaran()->first()->status_bayar);
    }

    private function buatSkemaUji(): void
    {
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
