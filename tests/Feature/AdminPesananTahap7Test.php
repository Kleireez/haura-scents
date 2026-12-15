<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Aroma;
use App\Models\KategoriAroma;
use App\Models\Struk;
use App\Services\TransaksiService;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\SkemaHauraUji;
use Tests\TestCase;

class AdminPesananTahap7Test extends TestCase
{
    use SkemaHauraUji;

    private Admin $admin;
    private Aroma $aroma;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatSkemaHaura();

        $this->admin = Admin::create([
            'nama'          => 'Kasir Satu',
            'username'      => 'kasir',
            'password_hash' => Hash::make('Kasir123'),
            'peran'         => 'kasir',
            'aktif'         => true,
        ]);

        $kat = KategoriAroma::create(['nama_kategori' => 'Manis']);
        $this->aroma = Aroma::create([
            'id_kategori'  => $kat->id_kategori,
            'nama_aroma'   => 'Baccarat Rouge 540',
            'harga_per_ml' => 4000,
            'status_stok'  => 'tersedia',
            'aktif'        => true,
        ]);
    }

    public function test_admin_pesanan_butuh_login(): void
    {
        $this->get(route('admin.pesanan.index'))->assertRedirect(route('admin.login'));
    }

    public function test_alur_verifikasi_bayar_siap_diambil_dan_terbit_satu_struk(): void
    {
        $trx = TransaksiService::buat([
            'nama_pembeli' => 'Nadia',
            'no_whatsapp'  => '081234567890',
            'metode_bayar' => 'qris',
            'item'         => [[
                'id_aroma'    => $this->aroma->id_aroma,
                'jumlah_ml'   => 20,
                'jenis_botol' => 'bawa_sendiri',
            ]],
        ], 'web');

        // 1. Verifikasi pembayaran -> pembayaran berhasil & transaksi diproses
        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.pesanan.verifikasi', $trx), ['aksi' => 'berhasil'])
            ->assertRedirect(route('admin.pesanan.show', $trx));

        $trx->refresh();
        $this->assertSame('diproses', $trx->status);
        $this->assertSame('berhasil', $trx->pembayaran()->first()->status_bayar);
        $this->assertSame($this->admin->id_admin, $trx->pembayaran()->first()->id_admin_verifikasi);

        // 2. Ubah ke siap_diambil -> struk terbit (1 transaksi = 1 struk)
        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.pesanan.status', $trx), ['status' => 'siap_diambil'])
            ->assertRedirect(route('admin.pesanan.show', $trx));

        $this->assertSame(1, Struk::where('id_transaksi', $trx->id_transaksi)->count());
        $nomorStruk = $trx->struk()->first()->nomor_struk;

        // 3. Halaman struk tampil
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.pesanan.struk', $trx))
            ->assertOk()
            ->assertSee($nomorStruk)
            ->assertSee('Baccarat Rouge 540');

        // 4. Ubah ke selesai tidak membuat struk duplikat
        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.pesanan.status', $trx), ['status' => 'selesai'])
            ->assertRedirect(route('admin.pesanan.show', $trx));

        $this->assertSame(1, Struk::where('id_transaksi', $trx->id_transaksi)->count());
    }
}
