@extends('layouts.app')
@section('title', 'Riwayat')
@section('content')
<h1>Riwayat pesanan</h1>
@forelse($orders as $o)
    <div class="card" style="margin-bottom:10px">
        <div class="baris"><b>{{ $o->kode_pesanan }}</b><span class="chip">{{ $o->label }}</span></div>
        <span class="muted">{{ $o->created_at->format('d M Y H:i') }} &middot; Meja {{ $o->nomor_meja }}</span>
        @foreach($o->items as $i)<div>{{ $i->jumlah }}x {{ $i->menu->nama_menu }}</div>@endforeach
        <div class="baris"><b>Total</b><b>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</b></div>
        <a class="btn ghost kecil" href="{{ route('status', $o) }}">Lihat status</a>
    </div>
@empty
    <p>Belum ada pesanan.</p>
    <a class="btn penuh" href="{{ route('menu') }}">Pilih menu</a>
@endforelse
@endsection
