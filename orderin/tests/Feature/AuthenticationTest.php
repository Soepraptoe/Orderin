<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Menu;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_customer_table_is_set_by_scanning_a_table_qr(): void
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
            ->assertDontSee('aria-label="Keluar"', false);

        $this->post(route('keluar'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/meja', ['meja' => 12])->assertNotFound();

        $this->get(route('scan', ['meja' => 12]))
            ->assertRedirect(route('menu'))
            ->assertSessionHas('meja', 12);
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
}
