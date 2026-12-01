@extends('layouts.app')
@section('title', 'Menu')
@section('content')
<h1>Pilih menu</h1>
@unless(session('meja'))
    <div class="err">Nomor meja belum terbaca. Scan QR di meja Anda sebelum checkout.</div>
@endunless
<div class="tabs">
    <a class="chip {{ $kategori ? 'mute' : '' }}" href="{{ route('menu') }}">Semua</a>
    @foreach($daftarKategori as $k)
        <a class="chip {{ $kategori === $k ? '' : 'mute' }}" href="{{ route('menu', ['k' => $k]) }}">{{ $k }}</a>
    @endforeach
</div>
@if($menus->isEmpty())
    <p class="muted">Belum ada menu yang tersedia.</p>
@endif
<div class="grid2">
@foreach($menus as $m)
    <div class="card">
        <div class="foto">@if($m->gambar_url)<img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}">@else foto @endif</div>
        <span class="nama">{{ $m->nama_menu }}</span>
        <span class="harga">Rp {{ number_format($m->harga, 0, ',', '.') }} &middot; {{ $m->stok > 0 ? 'sisa '.$m->stok : 'habis' }}</span>
        <form method="POST" action="{{ route('keranjang.tambah') }}">
            @csrf
            <input type="hidden" name="menu_id" value="{{ $m->id }}">
            <button class="btn kecil penuh {{ $m->stok > 0 ? '' : 'ghost' }}" {{ $m->stok > 0 ? '' : 'disabled' }}>{{ $m->stok > 0 ? 'Tambah' : 'Habis' }}</button>
        </form>
    </div>
@endforeach
</div>
<p class="muted" style="margin-top:16px"><a href="{{ route('riwayat') }}">Riwayat pesanan saya</a></p>
<div class="bar">
    <a class="btn penuh" href="{{ route('keranjang') }}">Keranjang ({{ $jumlahItem }}) &middot; Rp {{ number_format($total, 0, ',', '.') }}</a>
</div>
@endsection
