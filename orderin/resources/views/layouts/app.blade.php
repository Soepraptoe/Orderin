<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'ORDERIN!')</title>
@yield('head')
@include('layouts.css')
</head>
<body class="@yield('body-class')">
@if(!request()->routeIs('login'))
    <header class="top">
        <a class="logo" href="{{ route('menu') }}">ORDERIN!</a>
        @if(session('meja'))
            <span class="chip">Meja {{ session('meja') }}</span>
        @endif
        @auth
            @if(auth()->user()->role === 'pembeli')
                <form class="inline" method="POST" action="{{ route('keluar') }}">@csrf<button class="btn ghost kecil">Keluar</button></form>
            @endif
        @endauth
    </header>
@endif
<main class="wrap">
    @if(!request()->routeIs('login'))
        @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
        @if($errors->any())
            <div class="err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
    @endif
    @yield('content')
</main>
</body>
</html>