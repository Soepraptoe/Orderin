@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<h1>Daftar dulu</h1>
<p class="muted">Sekali saja. Setelah ini Anda otomatis masuk setiap scan QR.</p>
<form method="POST" action="{{ route('daftar') }}" class="stack">
    @csrf
    <label>Nama<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <button class="btn penuh">Daftar dan lanjut</button>
</form>
@endsection
