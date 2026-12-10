<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') - ORDERIN!</title>
@yield('head')
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@include('layouts.boot')
<header class="top">
    <a class="logo" href="{{ route('admin.pesanan') }}">ORDERIN! Admin</a>
    <nav class="nav">
        <a href="{{ route('admin.pesanan') }}" class="{{ request()->routeIs('admin.pesanan') ? 'aktif' : '' }}">Pesanan</a>
        <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'aktif' : '' }}">Laporan</a>
        <a href="{{ route('admin.menu') }}" class="{{ request()->routeIs('admin.menu*') ? 'aktif' : '' }}">Menu</a>
        <a href="{{ route('admin.promo') }}" class="{{ request()->routeIs('admin.promo*') ? 'aktif' : '' }}">Promo</a>
        <div class="admin-account">
            <span class="admin-account-name">{{ auth()->user()->name }}</span>
            <form class="inline" method="POST" action="{{ route('keluar') }}">@csrf<button class="btn ghost kecil">Keluar</button></form>
        </div>
    </nav>
</header>
<main class="wrap lebar">
    @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @if($errors->any())
        <div class="err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('content')
</main>
</body>
</html>
