@extends('layouts.app')
@section('title', 'Status pesanan')
@if(in_array($order->status, ['menunggu_pembayaran', 'diproses', 'siap_diambil']))
    @section('head')<meta http-equiv="refresh" content="5">@endsection
@endif
@section('content')
@php $tahap = ['menunggu_pembayaran' => 0, 'diproses' => 1, 'siap_diambil' => 2, 'selesai' => 3][$order->status] ?? -1; @endphp
<h1>Pesanan {{ $order->kode_pesanan }}</h1>
<p class="muted">Meja {{ $order->nomor_meja }} &middot; Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>

@if($order->status === 'siap_diambil')
    <div class="siap">
        <div>Pesanan siap diambil</div>
        <div class="besar">{{ $order->user->name }}</div>
        <div>{{ $order->kode_pesanan }} &middot; Meja {{ $order->nomor_meja }}</div>
        <div class="muted" style="margin:8px 0 0">Silakan ambil di kasir</div>
    </div>
@elseif($order->status === 'dibatalkan')
    <div class="err"><b>Pesanan dibatalkan.</b> Alasan: {{ $order->alasan_batal }}.
        @if($order->perlu_refund) Pembayaran Anda akan dikembalikan oleh kasir. Tunjukkan kode pesanan ini. @endif
    </div>
@elseif($order->status === 'kedaluwarsa')
    <div class="err">Waktu pembayaran habis dan pesanan dibatalkan. Silakan pesan lagi.</div>
    <a class="btn penuh" href="{{ route('menu') }}">Kembali ke menu</a>
@elseif($order->status === 'selesai')
    <div class="ok">Pesanan selesai. Terima kasih!</div>
@endif

@if($tahap >= 0)
    <div class="langkah {{ $tahap >= 0 ? 'ya' : '' }}"><span class="bulat"></span>Menunggu pembayaran</div>
    <div class="langkah {{ $tahap >= 1 ? 'ya' : '' }}"><span class="bulat"></span>Sedang diproses</div>
    <div class="langkah {{ $tahap >= 2 ? 'ya' : '' }}"><span class="bulat"></span>Siap diambil</div>
@endif

@if($order->status === 'menunggu_pembayaran')
    <a class="btn penuh" style="margin-top:12px" href="{{ route('bayar', $order) }}">Lanjutkan pembayaran</a>
@endif

<h2>Isi pesanan</h2>
@foreach($order->items as $i)
    <div class="baris"><span>{{ $i->jumlah }}x {{ $i->menu->nama_menu }}@if($i->catatan) <span class="muted">({{ $i->catatan }})</span>@endif</span><span>Rp {{ number_format($i->subtotal, 0, ',', '.') }}</span></div>
@endforeach
<p class="muted" style="margin-top:16px"><a href="{{ route('menu') }}">Pesan lagi</a> &middot; <a href="{{ route('riwayat') }}">Riwayat</a></p>
@endsection
