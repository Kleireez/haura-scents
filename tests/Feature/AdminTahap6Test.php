<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Aroma;
use App\Models\Botol;
use App\Models\KategoriAroma;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\SkemaHauraUji;
use Tests\TestCase;

class AdminTahap6Test extends TestCase
{
    use SkemaHauraUji;

    private Admin $admin;
    private KategoriAroma $kategori;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatSkemaHaura();

        $this->admin = Admin::create([
            'nama'          => 'Pemilik Uji',
            'username'      => 'pemilik',
            'password_hash' => Hash::make('Rahasia123'),
            'peran'         => 'pemilik',
            'aktif'         => true,
        ]);

        $this->kategori = KategoriAroma::create(['nama_kategori' => 'Fresh']);
    }

    public function test_halaman_admin_tanpa_login_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/aroma')->assertRedirect(route('admin.login'));
        $this->get('/admin/botol')->assertRedirect(route('admin.login'));
        $this->get('/admin/kategori')->assertRedirect(route('admin.login'));
    }

    public function test_admin_bisa_login_dan_logout_pakai_password_hash(): void
    {
        $this->post(route('admin.login.post'), [
            'username' => 'pemilik',
            'password' => 'salah',
        ])->assertSessionHasErrors('username');

        $this->post(route('admin.login.post'), [
            'username' => 'pemilik',
            'password' => 'Rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin, 'admin');

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Pemilik Uji');

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_admin_crud_aroma_upload_foto_dan_sembunyikan(): void
    {
        Storage::fake('public');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.aroma.store'), [
                'id_kategori'  => $this->kategori->id_kategori,
                'nama_aroma'   => 'Dior Sauvage',
                'deskripsi'    => 'Segar bergamot dan lada',
                'ketahanan'    => '8-10 jam',
                'harga_per_ml' => 3500,
                'asal_produk'  => 'Diimpor dari Bandung',
                'status_stok'  => 'tersedia',
                'populer'      => '1',
                'aktif'        => '1',
                'foto'         => UploadedFile::fake()->createWithContent('sauvage.png', $png),
            ])->assertRedirect(route('admin.aroma.index'));

        $aroma = Aroma::first();
        $this->assertNotNull($aroma);
        $this->assertTrue($aroma->populer);
        Storage::disk('public')->assertExists($aroma->foto);

        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.aroma.aktif', $aroma))
            ->assertRedirect(route('admin.aroma.index'));

        $this->assertFalse($aroma->fresh()->aktif);
    }

    public function test_admin_crud_botol(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.botol.store'), [
                'nama_botol'  => 'Botol Spray 30 ml',
                'ukuran_ml'   => 30,
                'harga_botol' => 8000,
                'aktif'       => '1',
            ])->assertRedirect(route('admin.botol.index'));

        $botol = Botol::first();
        $this->assertNotNull($botol);
        $this->assertSame(8000, $botol->harga_botol);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.botol.update', $botol), [
                'nama_botol'  => 'Botol Spray 50 ml',
                'ukuran_ml'   => 50,
                'harga_botol' => 12000,
                'aktif'       => '1',
            ])->assertRedirect(route('admin.botol.index'));

        $this->assertSame(50, $botol->fresh()->ukuran_ml);
    }
}
