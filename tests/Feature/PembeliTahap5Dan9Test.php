<?php

namespace Tests\Feature;

use App\Models\Aroma;
use App\Models\DaftarTungguStok;
use App\Models\InfoToko;
use App\Models\KategoriAroma;
use App\Services\TransaksiService;
use Tests\Concerns\SkemaHauraUji;
use Tests\TestCase;

class PembeliTahap5Dan9Test extends TestCase
{
    use SkemaHauraUji;

    private Aroma $aromaTersedia;
    private Aroma $aromaKosong;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatSkemaHaura();

        $kat = KategoriAroma::create(['nama_kategori' => 'Floral']);
        $this->aromaTersedia = Aroma::create([
            'id_kategori'  => $kat->id_kategori,
            'nama_aroma'   => 'Gucci Bloom',
            'harga_per_ml' => 3000,
            'status_stok'  => 'tersedia',
            'aktif'        => true,
        ]);
        $this->aromaKosong = Aroma::create([
            'id_kategori'  => $kat->id_kategori,
            'nama_aroma'   => 'Chanel Coco Mademoiselle',
            'harga_per_ml' => 3500,
            'status_stok'  => 'kosong',
            'aktif'        => true,
        ]);
        InfoToko::create([
            'id_toko'     => 1,
            'nama_toko'   => 'Haura Scents',
            'alamat'      => 'Jl. Contoh',
            'no_whatsapp' => '081234567890',
        ]);
    }

    public function test_cek_status_pesanan_berhasil_dan_kode_salah_menampilkan_pesan_jelas(): void
    {
        $trx = TransaksiService::buat([
            'nama_pembeli' => 'Sheryn',
            'no_whatsapp'  => '081234567890',
            'metode_bayar' => 'qris',
            'item'         => [[
                'id_aroma'    => $this->aromaTersedia->id_aroma,
                'jumlah_ml'   => 10,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'web');

        $this->get(route('pesanan.cek'))->assertOk();

        $this->post(route('pesanan.cari'), ['kode_transaksi' => 'HS-SALAH1'])
            ->assertRedirect(route('pesanan.cek'))
            ->assertSessionHas('galat');

        $this->post(route('pesanan.cari'), ['kode_transaksi' => strtolower($trx->kode_transaksi)])
            ->assertRedirect(route('pesanan.show', $trx->kode_transaksi));

        $this->get(route('pesanan.show', $trx->kode_transaksi))
            ->assertOk()
            ->assertSee($trx->kode_transaksi)
            ->assertSee('Gucci Bloom');
    }

    public function test_daftar_tunggu_hanya_untuk_aroma_kosong(): void
    {
        $this->get(route('aroma.show', $this->aromaKosong))
            ->assertOk()
            ->assertSee('Ingatkan Saya Saat Stok Tersedia');

        $this->post(route('tunggu.store', $this->aromaTersedia), [
            'nama_pembeli' => 'Sari',
            'no_whatsapp'  => '081234567890',
        ])->assertRedirect(route('aroma.show', $this->aromaTersedia))
            ->assertSessionHas('galat');

        $this->post(route('tunggu.store', $this->aromaKosong), [
            'nama_pembeli' => 'Sari',
            'no_whatsapp'  => '081234567890',
        ])->assertRedirect(route('aroma.show', $this->aromaKosong))
            ->assertSessionHas('sukses');

        $this->assertSame(1, DaftarTungguStok::where('id_aroma', $this->aromaKosong->id_aroma)->count());
    }

    public function test_katalog_tanpa_banner_gelap_dan_filter_bekerja(): void
    {
        $this->get(route('aroma.index', ['q' => 'Gucci']))
            ->assertOk()
            ->assertSee('Semua Koleksi')
            ->assertSee('Gucci Bloom')
            ->assertDontSee('Chanel Coco Mademoiselle');
    }
}
