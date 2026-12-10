<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function pesanan()
    {
        Order::bereskanKedaluwarsa();

        $aktif = Order::whereIn('status', ['diproses', 'siap_diambil'])
            ->with('user', 'items.menu')->orderBy('dibayar_at')->get();
        $menunggu = Order::where('status', 'menunggu_pembayaran')
            ->with('user')->orderBy('created_at')->get();

        $hariIni = today();
        $terbayarHariIni = Order::whereDate('dibayar_at', $hariIni)
            ->whereIn('status', Order::TERBAYAR);

        $ringkasan = [
            'pendapatan_hari_ini' => (clone $terbayarHariIni)->sum('total_harga'),
            'pesanan_hari_ini' => (clone $terbayarHariIni)->count(),
            'diproses' => $aktif->where('status', 'diproses')->count(),
            'siap_diambil' => $aktif->where('status', 'siap_diambil')->count(),
            'menunggu_jumlah' => $menunggu->count(),
            'menunggu_nominal' => $menunggu->sum('total_harga'),
            'selesai_hari_ini' => Order::whereDate('updated_at', $hariIni)->where('status', 'selesai')->count(),
            'batal_hari_ini' => Order::whereDate('dibatalkan_at', $hariIni)->where('status', 'dibatalkan')->count(),
            'menu_aktif' => Menu::where('is_active', true)->count(),
            'menu_total' => Menu::count(),
        ];

        $stokMenipis = Menu::where('is_active', true)
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->orderBy('nama_menu')
            ->get();

        $menuTerlaris = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->whereDate('orders.dibayar_at', $hariIni)
            ->whereIn('orders.status', Order::TERBAYAR)
            ->groupBy('menus.id', 'menus.nama_menu')
            ->selectRaw('menus.nama_menu, SUM(order_items.jumlah) as jumlah, SUM(order_items.subtotal) as pendapatan')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->get();

        $riwayatTerbaru = Order::with('user')
            ->whereDate('updated_at', $hariIni)
            ->whereIn('status', ['selesai', 'dibatalkan', 'kedaluwarsa'])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('admin.pesanan', compact(
            'aktif',
            'menunggu',
            'ringkasan',
            'stokMenipis',
            'menuTerlaris',
            'riwayatTerbaru'
        ));
    }

    public function ubahStatus(Order $order)
    {
        DB::transaction(function () use ($order) {
            $o = Order::lockForUpdate()->find($order->id);
            if ($o->status === 'diproses') {
                $o->update(['status' => 'siap_diambil', 'siap_diambil_at' => now()]);
            } elseif ($o->status === 'siap_diambil') {
                $o->update(['status' => 'selesai']);
            }
        });
        return back();
    }

    public function batal(Request $request, Order $order)
    {
        $data = $request->validate(['alasan' => 'required|string|max:200'], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        DB::transaction(function () use ($order, $data) {
            $o = Order::lockForUpdate()->with('items')->find($order->id);
            if (!in_array($o->status, ['menunggu_pembayaran', 'diproses', 'siap_diambil'])) {
                return;
            }
            $o->kembalikanStok();
            $o->update([
                'status' => 'dibatalkan',
                'dibatalkan_at' => now(),
                'alasan_batal' => $data['alasan'],
                'perlu_refund' => $o->dibayar_at !== null,
            ]);
        });

        return back()->with('ok', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function laporan(Request $request)
    {
        $tanggal = $request->query('tanggal');
        try {
            $tgl = $tanggal ? Carbon::parse($tanggal)->toDateString() : today()->toDateString();
        } catch (\Throwable $e) {
            $tgl = today()->toDateString();
        }

        $terbayar = Order::whereDate('dibayar_at', $tgl)->whereIn('status', Order::TERBAYAR);
        $pendapatan = (clone $terbayar)->sum('total_harga');
        $jumlahPesanan = (clone $terbayar)->count();

        $terjual = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->whereDate('orders.dibayar_at', $tgl)
            ->whereIn('orders.status', Order::TERBAYAR)
            ->groupBy('menus.id', 'menus.nama_menu')
            ->selectRaw('menus.nama_menu, SUM(order_items.jumlah) as jumlah, SUM(order_items.subtotal) as pendapatan')
            ->orderByDesc('jumlah')->get();

        $refund = Order::whereDate('dibatalkan_at', $tgl)->where('perlu_refund', true);
        $jumlahRefund = (clone $refund)->count();
        $nilaiRefund = (clone $refund)->sum('total_harga');

        return view('admin.laporan', compact('tgl', 'pendapatan', 'jumlahPesanan', 'terjual', 'jumlahRefund', 'nilaiRefund'));
    }
}
