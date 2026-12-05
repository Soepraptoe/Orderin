<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembeliController extends Controller
{
    private const MAKS_MEJA = 50;      // OQ-5: ganti sesuai jumlah meja asli
    private const MENIT_BAYAR = 10;    // OQ-4: batas waktu bayar

    // /m/5 : QR di meja 5
    public function scan($meja)
    {
        if (!ctype_digit((string) $meja) || (int) $meja < 1 || (int) $meja > self::MAKS_MEJA) {
            return response()->view('meja-salah', [], 404);
        }
        session(['meja' => (int) $meja]);
        return redirect()->route('menu');
    }

    // Satu QR untuk semua meja: pembeli mengisi nomor mejanya sendiri.
    public function simpanMeja(Request $request)
    {
        $data = $request->validate([
            'meja' => 'required|integer|min:1|max:' . self::MAKS_MEJA,
        ], [
            'meja.required' => 'Isi nomor meja Anda.',
            'meja.integer' => 'Nomor meja harus berupa angka.',
            'meja.min' => 'Nomor meja tidak valid.',
            'meja.max' => 'Nomor meja tidak valid (maksimal ' . self::MAKS_MEJA . ').',
        ]);
        session(['meja' => (int) $data['meja']]);
        return back()->with('ok', 'Nomor meja disimpan: ' . $data['meja'] . '.');
    }

    public function menu(Request $request)
    {
        Order::bereskanKedaluwarsa();

        $kategori = $request->query('k');
        $menus = Menu::where('is_active', true)
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('kategori')->orderBy('nama_menu')->get();
        $daftarKategori = Menu::where('is_active', true)->distinct()->orderBy('kategori')->pluck('kategori');

        [$jumlahItem, $total] = $this->ringkasKeranjang();

        return view('menu', compact('menus', 'daftarKategori', 'kategori', 'jumlahItem', 'total'));
    }

    public function tambah(Request $request)
    {
        $menu = Menu::where('is_active', true)->find($request->input('menu_id'));
        if (!$menu || $menu->stok < 1) {
            return back()->withErrors(['menu' => 'Menu ini sudah habis.']);
        }

        $cart = session('cart', []);
        $qty = ($cart[$menu->id]['qty'] ?? 0) + 1;
        if ($qty > $menu->stok) {
            return back()->withErrors(['menu' => "Stok {$menu->nama_menu} tinggal {$menu->stok}."]);
        }
        $cart[$menu->id] = ['qty' => $qty, 'catatan' => $cart[$menu->id]['catatan'] ?? ''];
        session(['cart' => $cart]);

        return back()->with('ok', "{$menu->nama_menu} masuk keranjang.");
    }

    public function keranjang()
    {
        [$baris, $total] = $this->barisKeranjang();
        return view('keranjang', compact('baris', 'total'));
    }

    public function simpanKeranjang(Request $request)
    {
        $request->validate([
            'items.*.qty' => 'required|integer|min:0|max:99',
            'items.*.catatan' => 'nullable|string|max:200',
        ]);

        $cart = [];
        foreach ((array) $request->input('items', []) as $id => $row) {
            if ((int) $row['qty'] > 0) {
                $cart[(int) $id] = ['qty' => (int) $row['qty'], 'catatan' => trim($row['catatan'] ?? '')];
            }
        }
        session(['cart' => $cart]);

        if ($request->input('aksi') === 'checkout') {
            return $this->checkout();
        }
        return redirect()->route('keranjang')->with('ok', 'Keranjang diperbarui.');
    }

    private function checkout()
    {
        $cart = session('cart', []);
        $meja = session('meja');

        if (!$meja) {
            return redirect()->route('keranjang')->withErrors(['meja' => 'Isi nomor meja Anda dulu sebelum checkout.']);
        }
        if (!$cart) {
            return redirect()->route('keranjang')->withErrors(['keranjang' => 'Keranjang masih kosong.']);
        }

        $hasil = DB::transaction(function () use ($cart, $meja) {
            $masalah = [];
            $baris = [];

            foreach ($cart as $id => $c) {
                $menu = Menu::lockForUpdate()->find($id);
                if (!$menu || !$menu->is_active) {
                    $masalah[] = 'Ada menu yang sudah tidak tersedia. Hapus dari keranjang.';
                } elseif ($menu->stok < $c['qty']) {
                    $masalah[] = "{$menu->nama_menu}: sisa stok {$menu->stok}, kurangi jumlahnya.";
                } else {
                    $baris[] = [$menu, $c];
                }
            }
            if ($masalah) {
                return ['masalah' => $masalah];
            }

            $urut = Order::whereDate('created_at', today())->lockForUpdate()->count() + 1;
            $total = 0;
            foreach ($baris as [$menu, $c]) {
                $total += $menu->harga * $c['qty'];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'kode_pesanan' => 'A-' . str_pad($urut, 3, '0', STR_PAD_LEFT),
                'nomor_meja' => $meja,
                'total_harga' => $total,
                'status' => 'menunggu_pembayaran',
                'kedaluwarsa_at' => now()->addMinutes(self::MENIT_BAYAR),
            ]);

            foreach ($baris as [$menu, $c]) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $c['qty'],
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $menu->harga * $c['qty'],
                    'catatan' => $c['catatan'] ?: null,
                ]);
                $menu->decrement('stok', $c['qty']); // stok dikunci sebelum bayar
            }

            return ['order' => $order];
        });

        if (isset($hasil['masalah'])) {
            return redirect()->route('keranjang')->withErrors($hasil['masalah']);
        }

        session()->forget('cart');
        return redirect()->route('bayar', $hasil['order']);
    }

    public function bayar(Order $order)
    {
        $this->pastikanMilik($order);
        Order::bereskanKedaluwarsa();
        $order->refresh();

        if ($order->status !== 'menunggu_pembayaran') {
            return redirect()->route('status', $order);
        }
        return view('bayar', compact('order'));
    }

    // SIMULASI pembayaran untuk demo (OQ-1). Ganti dengan konfirmasi QRIS asli nanti.
    public function simulasiBayar(Order $order)
    {
        $this->pastikanMilik($order);

        DB::transaction(function () use ($order) {
            $o = Order::lockForUpdate()->find($order->id);
            if ($o->status === 'menunggu_pembayaran' && $o->kedaluwarsa_at->isFuture()) {
                $o->update(['status' => 'diproses', 'dibayar_at' => now()]);
            }
        });

        return redirect()->route('status', $order);
    }

    public function status(Order $order)
    {
        $this->pastikanMilik($order);
        Order::bereskanKedaluwarsa();
        $order->refresh()->load('items.menu', 'user');
        return view('status', compact('order'));
    }

    public function riwayat()
    {
        Order::bereskanKedaluwarsa();
        $orders = Order::where('user_id', auth()->id())->with('items.menu')->latest()->get();
        return view('riwayat', compact('orders'));
    }

    private function pastikanMilik(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 404);
    }

    private function barisKeranjang(): array
    {
        $cart = session('cart', []);
        $baris = [];
        $total = 0;
        foreach (Menu::whereIn('id', array_keys($cart))->where('is_active', true)->get() as $menu) {
            $qty = $cart[$menu->id]['qty'];
            $baris[] = ['menu' => $menu, 'qty' => $qty, 'catatan' => $cart[$menu->id]['catatan'] ?? ''];
            $total += $menu->harga * $qty;
        }
        return [$baris, $total];
    }

    private function ringkasKeranjang(): array
    {
        [$baris, $total] = $this->barisKeranjang();
        return [array_sum(array_column($baris, 'qty')), $total];
    }
}