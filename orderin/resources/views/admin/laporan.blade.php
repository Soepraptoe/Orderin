@extends('layouts.admin')
@section('title', 'Laporan harian')
@section('content')
<h1>Laporan harian</h1>
<form method="GET" action="{{ route('admin.laporan') }}" class="aksi" style="align-items:flex-end;margin-bottom:12px">
    <label style="max-width:220px">Tanggal<input type="date" name="tanggal" value="{{ $tgl }}"></label>
    <button class="btn">Tampilkan</button>
</form>
<div class="grid3" style="margin-bottom:16px">
    <div class="card"><span class="muted">Total pendapatan</span><span class="angka">Rp {{ number_format($pendapatan, 0, ',', '.') }}</span></div>
    <div class="card"><span class="muted">Jumlah pesanan</span><span class="angka">{{ $jumlahPesanan }}</span></div>
    @if($jumlahRefund > 0)
        <div class="card"><span class="muted">Perlu refund (tidak masuk pendapatan)</span><span class="angka">{{ $jumlahRefund }} &middot; Rp {{ number_format($nilaiRefund, 0, ',', '.') }}</span></div>
    @endif
</div>
@if($terjual->isEmpty())
    <p>Belum ada penjualan pada tanggal ini.</p>
@else
<table>
    <thead><tr><th>Menu terjual</th><th>Jumlah</th><th>Pendapatan</th></tr></thead>
    <tbody>
    @foreach($terjual as $t)
        <tr><td>{{ $t->nama_menu }}</td><td>{{ $t->jumlah }}</td><td>Rp {{ number_format($t->pendapatan, 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
</table>
@endif
@endsection
