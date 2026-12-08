@extends('layouts.app')
@section('title', 'Menu')
@section('body-class', 'menu-page')
@section('content')
@php
    $tenant = $kategori ?: ($daftarKategori->first() ?: 'Semua Tenant');
    $namaPelanggan = auth()->user()->name ?? 'Tamu';
    $namaPelanggan = explode(' ', trim($namaPelanggan))[0];
@endphp

<div class="menu-hero{{ $promos->isNotEmpty() ? ' has-promos' : '' }}"
     @if($promos->count() > 1) data-promo-carousel data-promo-interval="3000" role="region" aria-label="Promo kantin" @endif>
    @if($promos->isNotEmpty())
        <div class="promo-track" data-promo-track>
            @foreach($promos as $promo)
                <div class="promo-slide" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                    <picture>
                        @if($promo->gambar_mobile)
                            <source media="(max-width: 640px)" srcset="{{ asset('uploads/promos/' . $promo->gambar_mobile) }}">
                        @endif
                        <img src="{{ asset('uploads/promos/' . $promo->gambar) }}" alt="Promo kantin {{ $loop->iteration }}">
                    </picture>
                </div>
            @endforeach
        </div>
    @endif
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
            @endif
            <a class="round-action" href="{{ route('keranjang') }}" aria-label="Keranjang">
                <svg viewBox="0 0 24 24"><path d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 7H6M9 20h.01M17 20h.01"/></svg>
            </a>
            <form method="POST" action="{{ route('keluar') }}">
                @csrf
                <button type="submit" class="logout-menu" aria-label="Keluar">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
    <div class="hero-copy">
        <div class="hero-tags">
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
@if($promos->count() > 1)
    <script>
        (() => {
            const carousel = document.querySelector('[data-promo-carousel]');
            const track = carousel && carousel.querySelector('[data-promo-track]');
            if (!carousel || !track) return;

            const slides = Array.from(track.querySelectorAll('.promo-slide'));
            if (slides.length < 2) return;

            let activeSlide = 0;
            window.setInterval(() => {
                activeSlide = (activeSlide + 1) % slides.length;
                track.style.transform = `translateX(-${activeSlide * 100}%)`;
                slides.forEach((slide, index) => {
                    slide.setAttribute('aria-hidden', index === activeSlide ? 'false' : 'true');
                });
            }, Number(carousel.dataset.promoInterval));
        })();
    </script>
@endif
@endsection