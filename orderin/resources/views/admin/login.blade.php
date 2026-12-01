@extends('layouts.app')
@section('title', 'Login admin')
@section('content')
<h1>Login admin</h1>
<form method="POST" action="{{ url('/admin/login') }}" class="stack">
    @csrf
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn penuh">Masuk</button>
</form>
@endsection
