@extends('layouts.admin')
@section('title', 'Kelola menu')
@section('content')
<div class="baris" style="align-items:center"><h1>Kelola menu</h1><a class="btn" href="{{ route('admin.menu.baru') }}">Tambah menu</a></div>
<div style="overflow-x:auto">
<table>
    <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($menus as $m)
        <tr>
            <td>{{ $m->nama_menu }}</td>
            <td>{{ $m->kategori }}</td>
            <td>Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
            <td>{{ $m->stok }}</td>
            <td>{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>
                <a class="btn ghost kecil" href="{{ route('admin.menu.ubah', $m) }}">Ubah</a>
                <form class="inline" method="POST" action="{{ route('admin.menu.toggle', $m) }}">
                    @csrf
                    <button class="btn ghost kecil">{{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada menu. Klik Tambah menu.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
