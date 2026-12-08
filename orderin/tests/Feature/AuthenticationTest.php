<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Promo;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_customer_share_the_login_page(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke ORDERIN!')
            ->assertSee('auth-login-brand')
            ->assertDontSee('Kembali ke Kantin');

        $this->get('/admin/login')
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_sign_in_from_the_shared_login_page(): void
    {
        $admin = new User();
        $admin->forceFill([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('admin-secret'),
            'role' => 'admin',
        ])->save();

        $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'admin-secret',
        ])->assertRedirect(route('admin.pesanan'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_can_register_with_email_and_password(): void
    {
        $this->post(route('daftar'), [
            'name' => 'Pelanggan',
            'email' => 'customer@example.test',
            'password' => 'customer-secret',
            'password_confirmation' => 'customer-secret',
        ])->assertRedirect(route('menu'));

        $customer = User::where('email', 'customer@example.test')->firstOrFail();

        $this->assertSame('pembeli', $customer->role);
        $this->assertTrue(Hash::check('customer-secret', $customer->password));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_customer_registration_does_not_replace_an_existing_account(): void
    {
        $customer = new User();
        $customer->forceFill([
            'name' => 'Pelanggan lama',
            'email' => 'customer@example.test',
            'password' => Hash::make('old-secret'),
            'role' => 'pembeli',
        ])->save();

        $this->from(route('daftar.form'))->post(route('daftar'), [
            'name' => 'Pelanggan baru',
            'email' => 'customer@example.test',
            'password' => 'new-secret',
            'password_confirmation' => 'new-secret',
        ])->assertRedirect(route('daftar.form'))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-secret', $customer->fresh()->password));
    }

    public function test_account_reset_migration_removes_buyers_but_keeps_admins(): void
    {
        $admin = new User();
        $admin->forceFill([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('admin-secret'),
            'role' => 'admin',
        ])->save();

        $customer = new User();
        $customer->forceFill([
            'name' => 'Pelanggan lama',
            'email' => 'customer@example.test',
            'password' => Hash::make('old-secret'),
            'role' => 'pembeli',
        ])->save();

        $migration = require database_path('migrations/2026_12_09_000001_delete_existing_buyer_accounts.php');
        $migration->up();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
    }

    public function test_customer_qr_link_opens_menu_without_setting_a_table(): void
    {
        $customer = new User();
        $customer->forceFill([
            'name' => 'Pelanggan',
            'email' => 'customer@example.test',
            'password' => Hash::make('customer-secret'),
            'role' => 'pembeli',
        ])->save();

        $this->actingAs($customer)
            ->get(route('menu'))
            ->assertOk()
            ->assertDontSee('SCAN QR MEJA')
            ->assertDontSee('Scan QR di meja')
            ->assertDontSee('QR Kantin Kampus')
            ->assertDontSee('Pilihan favorit yang siap melengkapi aktivitas Anda di kampus.')
            ->assertDontSee('Cari Semua Tenant')
            ->assertSee('aria-label="Keluar"', false)
            ->assertDontSee('name="meja"', false);

        $this->get(route('keranjang'))
            ->assertOk()
            ->assertDontSee('Scan QR di meja')
            ->assertDontSee('aria-label="Keluar"', false);

        $this->post(route('keluar'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/meja', ['meja' => 12])->assertNotFound();

        $this->get(route('scan', ['meja' => 12]))
            ->assertRedirect(route('menu'))
            ->assertSessionMissing('meja');
    }

    public function test_customer_can_checkout_without_scanning_a_qr(): void
    {
        $customer = new User();
        $customer->forceFill([
            'name' => 'Pelanggan',
            'email' => 'customer@example.test',
            'password' => Hash::make('customer-secret'),
            'role' => 'pembeli',
        ])->save();

        $menu = new Menu();
        $menu->forceFill([
            'nama_menu' => 'Nasi Goreng',
            'kategori' => 'Makanan',
            'harga' => 8000,
            'stok' => 5,
            'is_active' => true,
        ])->save();

        $this->actingAs($customer)
            ->post(route('keranjang.tambah'), ['menu_id' => $menu->id])
            ->assertRedirect();

        $this->get(route('keranjang'))
            ->assertOk()
            ->assertSee('Checkout')
            ->assertDontSee('Scan QR di meja')
            ->assertDontSee('value="checkout" disabled', false);

        $this->post(route('keranjang.simpan'), [
            'items' => [$menu->id => ['qty' => 1, 'catatan' => '']],
            'aksi' => 'checkout',
        ])->assertRedirect(route('bayar', Order::firstOrFail()));

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'nomor_meja' => null,
            'total_harga' => 8000,
        ]);
    }

    public function test_admin_header_shows_account_name_and_logout_action(): void
    {
        $admin = new User();
        $admin->forceFill([
            'name' => 'Admin Kantin',
            'email' => 'admin@example.test',
            'password' => Hash::make('admin-secret'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin)
            ->get(route('admin.pesanan'))
            ->assertOk()
            ->assertSee('Admin Kantin')
            ->assertSee('Keluar')
            ->assertDontSee('admin@example.test');

        $this->post(route('keluar'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_database_seeder_adds_camilan_items_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Dimsum Ayam',
            'kategori' => 'Camilan',
        ]);
        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Kentang Goreng',
            'kategori' => 'Camilan',
        ]);
        $this->assertSame(5, Menu::where('kategori', 'Camilan')->count());
    }

    public function test_admin_can_upload_a_promo_slide(): void
    {
        $admin = new User();
        $admin->forceFill([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('admin-secret'),
            'role' => 'admin',
        ])->save();

        $storedImage = null;
        try {
            $this->actingAs($admin)
                ->from(route('admin.promo'))
                ->post(route('admin.promo.update', 1), [
                    'gambar' => UploadedFile::fake()->create('promo.jpg', 10)->mimeType('image/jpeg'),
                ])
                ->assertRedirect(route('admin.promo'));

            $promo = Promo::where('slot', 1)->firstOrFail();
            $storedImage = $promo->gambar;
            $this->assertFileExists(public_path('uploads/promos/' . $storedImage));
        } finally {
            if ($storedImage) {
                File::delete(public_path('uploads/promos/' . $storedImage));
            }
        }
    }

    public function test_menu_carousel_renders_promo_slides_with_optional_mobile_crops(): void
    {
        $customer = new User();
        $customer->forceFill([
            'name' => 'Pelanggan',
            'email' => 'customer@example.test',
            'password' => Hash::make('customer-secret'),
            'role' => 'pembeli',
        ])->save();

        foreach (range(1, 3) as $slot) {
            Promo::create([
                'slot' => $slot,
                'gambar' => "promo_{$slot}.webp",
                'gambar_mobile' => "promo_{$slot}_mobile.webp",
            ]);
        }

        $response = $this->actingAs($customer)->get(route('menu'))->assertOk();
        $response->assertSee('data-promo-interval="3000"', false)
            ->assertSee('promo_1.webp')
            ->assertSee('promo_1_mobile.webp');

        $this->assertSame(3, substr_count($response->getContent(), 'class="promo-slide"'));
    }
}
