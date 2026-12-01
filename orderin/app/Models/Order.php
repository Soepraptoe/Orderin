<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'kedaluwarsa_at' => 'datetime',
        'dibayar_at' => 'datetime',
        'siap_diambil_at' => 'datetime',
        'dibatalkan_at' => 'datetime',
        'perlu_refund' => 'boolean',
    ];

    public const LABEL = [
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'diproses' => 'Sedang diproses',
        'siap_diambil' => 'Siap diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
        'kedaluwarsa' => 'Kedaluwarsa',
    ];

    // Status yang dihitung sebagai pendapatan.
    public const TERBAYAR = ['diproses', 'siap_diambil', 'selesai'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getLabelAttribute(): string
    {
        return self::LABEL[$this->status] ?? $this->status;
    }

    public function kembalikanStok(): void
    {
        foreach ($this->items as $item) {
            Menu::where('id', $item->menu_id)->increment('stok', $item->jumlah);
        }
    }

    // InfinityFree tidak punya cron, jadi pesanan kedaluwarsa dibereskan
    // setiap kali halaman terkait dibuka.
    public static function bereskanKedaluwarsa(): void
    {
        $ids = static::where('status', 'menunggu_pembayaran')
            ->where('kedaluwarsa_at', '<', now())
            ->pluck('id');

        foreach ($ids as $id) {
            DB::transaction(function () use ($id) {
                $order = static::lockForUpdate()->find($id);
                if (!$order || $order->status !== 'menunggu_pembayaran') {
                    return;
                }
                $order->kembalikanStok();
                $order->update(['status' => 'kedaluwarsa']);
            });
        }
    }
}
