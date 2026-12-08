@extends('layouts.app')
@section('title', 'Masuk')
@section('body-class', 'auth-login')
@section('content')
<header class="auth-login-header">
    <a class="auth-login-back" href="{{ route('menu') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h11"/></svg>
        Kembali ke Kantin
    </a>
    <a class="auth-login-brand" href="{{ route('menu') }}" aria-label="ORDERIN!">
        <span class="auth-login-brand-mark" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="1" width="5" height="5" rx="1"/><rect x="10" y="1" width="5" height="5" rx="1"/><rect x="1" y="10" width="5" height="5" rx="1"/><rect x="10" y="10" width="5" height="5" rx="1"/></svg>
        </span>
        <span>ORDERIN<span class="auth-login-brand-dot">!</span></span>
    </a>
</header>
<div class="auth-login-main">
    <section class="auth-login-card" aria-labelledby="auth-login-title">
        <div class="auth-login-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/><rect x="9" y="10" width="6" height="5" rx="1"/><path d="M10 10V8.5a2 2 0 0 1 4 0V10"/></svg>
        </div>
        <h1 class="auth-login-title" id="auth-login-title">Masuk ke ORDERIN!</h1>
        <p class="auth-login-description">Masuk sebagai pelanggan untuk memesan atau admin untuk mengelola kantin.</p>

        @if($errors->any())
            <div class="err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="auth-login-form">
            @csrf
            <label>
                Email <span class="auth-login-description">Admin menggunakan email sebagai username.</span>
                <span class="auth-login-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@email.com" required>
                </span>
            </label>
            <label>
                Password
                <span class="auth-login-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    <input type="password" name="password" autocomplete="current-password" required>
                </span>
            </label>
            <button type="submit" class="auth-login-button">Masuk</button>
        </form>
        <p class="auth-login-description" style="margin-top:16px">Belum punya akun pelanggan? <a href="{{ route('daftar.form') }}">Daftar</a></p>
    </section>
</div>
@endsection
