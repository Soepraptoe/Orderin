@extends('layouts.app')
@section('title', 'Menu')
@section('body-class', 'menu-page')
@section('content')
@php
    $tenant = $kategori ?: ($daftarKategori->first() ?: 'Semua Tenant');
    $namaPelanggan = auth()->user()->name ?? 'Tamu';
    $namaPelanggan = explode(' ', trim($namaPelanggan))[0];
@endphp

<div class="menu-hero">
    <div class="menu-nav">
        <a class="brand" href="{{ route('menu') }}" aria-label="Orderin beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 4h5v5H4zm11 0h5v5h-5zM4 15h5v5H4zm11 0h5v5h-5zm-4-4h2v2h-2z"/></svg>
            </span>
            <span>ORDERIN<span class="brand-dot">!</span></span>
        </a>
        <div class="nav-actions">
            <a class="round-action" href="{{ route('riwayat') }}" aria-label="Riwayat pesanan">
                <svg viewBox="0 0 24 24"><path d="M12 6v6l4 2M21 12a9 9 0 1 1-2.64-6.36M21 3v6h-6"/></svg>
            </a>
            @if(session('meja'))
                <span class="table-pill">#{{ str_pad(session('meja'), 3, '0', STR_PAD_LEFT) }}</span>
            @else
                <span class="table-pill">SCAN QR MEJA</span>
            @endif
            <a class="round-action" href="{{ route('keranjang') }}" aria-label="Keranjang">
                <svg viewBox="0 0 24 24"><path d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 7H6M9 20h.01M17 20h.01"/></svg>
            </a>
        </div>
    </div>
    <div class="hero-copy">
        <div class="hero-tags">
            <span class="tag tag-green">QR Kantin Kampus</span>
            <span class="tag tag-glass">Halo, {{ $namaPelanggan }}</span>
        </div>
        <h1>Kantin Kampus ORDERIN!</h1>
        <p>Pilih tenant, pesan tanpa antre, bayar langsung via Midtrans QRIS.</p>
    </div>
</div>

<nav class="tenant-bar" aria-label="Tenant">
    <div class="tenant-list">
        <a class="tenant-tab {{ !$kategori ? 'active' : '' }}" href="{{ route('menu') }}">
            <span class="online-dot"></span>Semua
        </a>
        @foreach($daftarKategori as $k)
            <a class="tenant-tab {{ $kategori === $k ? 'active' : '' }}" href="{{ route('menu', ['k' => $k]) }}">
                <span class="online-dot"></span>{{ $k }}
            </a>
        @endforeach
    </div>
</nav>

<main class="menu-main">
    @if(session('ok'))<div class="ok menu-alert">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="err menu-alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    @unless(session('meja'))
        <p class="muted menu-alert">Scan QR di meja untuk mengisi nomor meja otomatis sebelum checkout.</p>
    @endunless

    <section class="tenant-card">
        <div class="tenant-info">
            <div class="tenant-icon">
                <svg viewBox="0 0 24 24"><path d="M5 10h14l-1 10H6L5 10zm3-5h8l2 5H6l2-5zm3 9v2m4-2v2"/></svg>
            </div>
            <div>
                <div class="tenant-title"><h2>{{ $tenant }}</h2><span class="open-badge">Buka</span></div>
                <p>Pilihan favorit yang siap melengkapi aktivitas Anda di kampus.</p>
                <div class="tenant-meta">
                    <span>Booth Kampus</span>
                    <span>Estimasi 3–5 mnt</span>
                </div>
            </div>
        </div>
        <a class="all-tenant-button" href="{{ route('menu') }}">Cari Semua Tenant</a>
    </section>

    <div class="menu-heading">
        <h2>Menu {{ $tenant }} ({{ $menus->count() }})</h2>
    </div>

    @if($menus->isEmpty())
        <p class="muted menu-empty">Belum ada menu yang tersedia untuk tenant ini.</p>
    @else
        <div class="menu-grid">
            @foreach($menus as $m)
                <article class="menu-card">
                    <div class="menu-photo">
                        @if($m->gambar_url)
                            <img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}">
                        @else
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18h16M6 18V9h12v9M8 9V6h8v3"/></svg>
                        @endif
                    </div>
                    <div class="menu-card-body">
                        <h3>{{ $m->nama_menu }}</h3>
                        <div class="menu-card-meta">
                            <strong>Rp{{ number_format($m->harga, 0, ',', '.') }}</strong>
                            <span>Stok: {{ $m->stok }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('keranjang.tambah') }}" class="add-form">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $m->id }}">
                        <button class="add-button" {{ $m->stok > 0 ? '' : 'disabled' }}>
                            {{ $m->stok > 0 ? 'Tambah' : 'Habis' }}
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
</main>

<div class="cart-bar">
    <a href="{{ route('keranjang') }}">
        <span>Keranjang ({{ $jumlahItem }})</span>
        <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
    </a>
</div>
@endsection