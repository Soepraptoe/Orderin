<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderByDesc('is_active')->orderBy('kategori')->orderBy('nama_menu')->get();
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.form', ['menu' => new Menu(['stok' => 0, 'harga' => 0])]);
    }

    public function store(Request $request)
    {
        $menu = new Menu();
        $this->simpan($request, $menu);
        return redirect()->route('admin.menu')->with('ok', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.form', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->simpan($request, $menu);
        return redirect()->route('admin.menu')->with('ok', 'Menu diperbarui.');
    }

    // "Hapus" = nonaktifkan, karena riwayat pesanan masih memakai menu ini.
    public function toggle(Menu $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);
        return back()->with('ok', $menu->is_active ? 'Menu diaktifkan.' : 'Menu dinonaktifkan.');
    }

    private function simpan(Request $request, Menu $menu): void
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'harga.required' => 'Harga wajib diisi (angka).',
            'stok.required' => 'Stok wajib diisi (angka).',
            'gambar.image' => 'File harus berupa gambar JPG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time() . '_' . bin2hex(random_bytes(3)) . '.' . $file->getClientOriginalExtension();
            // Simpan langsung di folder public (InfinityFree tidak mendukung storage:link).
            $file->move(public_path('uploads/menu'), $nama);
            $data['gambar'] = $nama;
        } else {
            unset($data['gambar']);
        }

        $menu->fill($data)->save();
    }
}
