@extends('layouts.admin')
@section('title', $menu->exists ? 'Ubah menu' : 'Tambah menu')
@section('content')
<h1>{{ $menu->exists ? 'Ubah menu' : 'Tambah menu' }}</h1>
<form method="POST" enctype="multipart/form-data" class="stack" style="max-width:480px"
      action="{{ $menu->exists ? route('admin.menu.perbarui', $menu) : route('admin.menu.simpan') }}">
    @csrf
    <label>Nama menu<input name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required maxlength="100"></label>
    <label>Kategori<input name="kategori" value="{{ old('kategori', $menu->kategori) }}" required maxlength="50" placeholder="Contoh: Makanan"></label>
    <label>Harga (Rupiah)<input type="number" min="0" name="harga" value="{{ old('harga', $menu->harga) }}" required></label>
    <label>Stok<input type="number" min="0" name="stok" value="{{ old('stok', $menu->stok) }}" required></label>
    <label>Foto (JPG atau PNG, maks 2 MB)<input type="file" name="gambar" accept="image/png,image/jpeg"></label>
    @if($menu->gambar_url)<img src="{{ $menu->gambar_url }}" alt="Foto saat ini" style="max-width:160px;border-radius:8px">@endif
    <button class="btn">Simpan</button>
    <a href="{{ route('admin.menu') }}">Batal</a>
</form>
@endsection
