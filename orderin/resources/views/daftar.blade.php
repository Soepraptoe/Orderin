@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<h1>Buat akun pelanggan</h1>
<p class="muted">Buat akun dengan email dan password untuk mulai memesan.</p>
<form method="POST" action="{{ route('daftar') }}" class="stack">
    @csrf
    <label>Nama<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
    <label>Konfirmasi password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
    <button class="btn penuh">Daftar dan lanjut</button>
</form>
<p class="muted" style="margin-top:16px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
