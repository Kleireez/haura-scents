<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Aroma;
use App\Models\Botol;
use App\Models\DaftarTungguStok;
use App\Models\InfoToko;
use App\Models\KategoriAroma;
use App\Models\Transaksi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\SkemaHauraUji;
use Tests\TestCase;

class AdminTahap8Dan9Test extends TestCase
{
    use SkemaHauraUji;

    private Admin $admin;
    private Aroma $aroma;
    private Botol $botol;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatSkemaHaura();

        $this->admin = Admin::create([
            'nama'          => 'Andra Kasir',
            'username'      => 'andra',
            'password_hash' => Hash::make('Andra123'),
            'peran'         => 'kasir',
            'aktif'         => true,
        ]);

        $kat = KategoriAroma::create(['nama_kategori' => 'Woody']);
        $this->aroma = Aroma::create([
            'id_kategori'  => $kat->id_kategori,
            'nama_aroma'   => 'Creed Aventus',
            'harga_per_ml' => 4000,
            'status_stok'  => 'tersedia',
            'aktif'        => true,
        ]);

        $this->botol = Botol::create([
            'nama_botol'  => 'Botol 30 ml',
            'ukuran_ml'   => 30,
            'harga_botol' => 8000,
            'aktif'       => true,
        ]);

        InfoToko::create([
            'id_toko'   => 1,
            'nama_toko' => '[Nama Toko]',
        ]);
    }

    public function test_kasir_catat_penjualan_toko_pakai_transaksi_service_dan_terbit_struk(): void
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.penjualan.store'), [
                'metode_bayar' => 'tunai',
                'item'         => [[
                    'id_aroma'    => $this->aroma->id_aroma,
                    'jumlah_ml'   => 30,
                    'jenis_botol' => 'dari_toko',
                    'id_botol'    => $this->botol->id_botol,
                ]],
            ]);

        $trx = Transaksi::with(['struk', 'pembayaran'])->first();
        $this->assertNotNull($trx);
        $response->assertRedirect(route('admin.pesanan.struk', $trx));

        $this->assertSame('toko', $trx->sumber);
        $this->assertSame('selesai', $trx->status);
        $this->assertSame(128000, $trx->total_harga);
        $this->assertSame($this->admin->id_admin, $trx->id_admin);
        $this->assertSame('berhasil', $trx->pembayaran->first()->status_bayar);
        $this->assertNotNull($trx->struk);
    }

    public function test_admin_ubah_info_toko_dan_unggah_qris(): void
    {
        Storage::fake('public');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.toko.update'), [
                'nama_toko'   => 'Haura Scents Pekanbaru',
                'alamat'      => 'Jl. Sudirman No. 10, Pekanbaru',
                'jam_buka'    => '10.00 - 21.00 WIB',
                'no_whatsapp' => '081234567890',
                'nama_bank'   => 'BCA',
                'no_rekening' => '1234567890',
                'atas_nama'   => 'Haura Scents',
                'gambar_qris' => UploadedFile::fake()->createWithContent('qris.png', $png),
            ])->assertRedirect(route('admin.toko.edit'));

        $toko = InfoToko::ambil();
        $this->assertSame('Haura Scents Pekanbaru', $toko->nama_toko);
        Storage::disk('public')->assertExists($toko->gambar_qris);
    }

    public function test_admin_daftar_tunggu_tandai_sudah_dikabari(): void
    {
        $tunggu = DaftarTungguStok::create([
            'id_aroma'       => $this->aroma->id_aroma,
            'nama_pembeli'   => 'Dini',
            'no_whatsapp'    => '081299998888',
            'tanggal_daftar' => now(),
            'status'         => 'menunggu',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.tunggu.index'))
            ->assertOk()
            ->assertSee('Dini')
            ->assertSee('https://wa.me/6281299998888');

        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.tunggu.kabari', $tunggu))
            ->assertRedirect(route('admin.tunggu.index'));

        $this->assertSame('sudah_dikabari', $tunggu->fresh()->status);
    }
}
