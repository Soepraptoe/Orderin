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
        $contoh = [
            ['Makanan Contoh 1', 'Makanan', 15000, 20, 'makanan-1.jpg'],
            ['Makanan Contoh 2', 'Makanan', 18000, 15, 'makanan-2.jpg'],
            ['Makanan Contoh 3', 'Makanan', 12000, 3, 'makanan-3.jpg'],
            ['Minuman Contoh 1', 'Minuman', 5000, 30, 'minuman-1.jpg'],
            ['Minuman Contoh 2', 'Minuman', 8000, 25, 'minuman-2.jpg'],
            ['Minuman Contoh 3', 'Minuman', 10000, 0, 'minuman-3.jpg'],
        ];
        foreach ($contoh as [$nama, $kat, $harga, $stok, $gambar]) {
            $menu = Menu::firstOrCreate(
                ['nama_menu' => $nama, 'kategori' => $kat],
                ['harga' => $harga, 'stok' => $stok, 'gambar' => $gambar, 'is_active' => true]
            );
            if (!$menu->gambar) {
                $menu->update(['gambar' => $gambar]);
            }
        }

        $camilan = [
            ['Dimsum Ayam', 12000, 20, 'dimsum-ayam.jpg'],
            ['Kentang Goreng', 10000, 25, 'kentang-goreng.jpg'],
            ['Cireng', 8000, 20, 'cireng.jpg'],
            ['Sosis Bakar', 10000, 20, 'sosis-bakar.jpg'],
            ['Tahu Crispy', 8000, 20, 'tahu-crispy.jpg'],
        ];

        foreach ($camilan as [$nama, $harga, $stok, $gambar]) {
            $menu = Menu::firstOrCreate(
                ['nama_menu' => $nama, 'kategori' => 'Camilan'],
                ['harga' => $harga, 'stok' => $stok, 'gambar' => $gambar, 'is_active' => true]
            );
            if (!$menu->gambar) {
                $menu->update(['gambar' => $gambar]);
            }
        }
    }
}
