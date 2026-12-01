<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI password ini sebelum dipakai sungguhan.
        if (!User::where('email', 'admin@orderin.test')->exists()) {
            $admin = new User();
            $admin->forceFill([
                'name' => 'Admin',
                'email' => 'admin@orderin.test',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ])->save();
        }

        // Menu contoh (placeholder). Ganti lewat web admin atau edit di sini.
        if (Menu::count() === 0) {
            $contoh = [
                ['Makanan Contoh 1', 'Makanan', 15000, 20],
                ['Makanan Contoh 2', 'Makanan', 18000, 15],
                ['Makanan Contoh 3', 'Makanan', 12000, 3],
                ['Minuman Contoh 1', 'Minuman', 5000, 30],
                ['Minuman Contoh 2', 'Minuman', 8000, 25],
                ['Minuman Contoh 3', 'Minuman', 10000, 0],
            ];
            foreach ($contoh as [$nama, $kat, $harga, $stok]) {
                Menu::create(['nama_menu' => $nama, 'kategori' => $kat, 'harga' => $harga, 'stok' => $stok, 'is_active' => true]);
            }
        }
    }
}
