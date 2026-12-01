@extends('layouts.admin')
@section('title', 'Pesanan masuk')
@section('head')<meta http-equiv="refresh" content="10">@endsection
@section('content')
<h1>Pesanan masuk</h1>
<p class="muted">Halaman memuat ulang otomatis tiap 10 detik. Urutan dari pesanan yang dibayar paling awal.</p>

@if($aktif->isEmpty())
    <p>Belum ada pesanan yang perlu diproses.</p>
@endif
<div class="grid3">
@foreach($aktif as $o)
    <div class="card">
        <div class="baris"><b style="font-size:18px">{{ $o->kode_pesanan }} &middot; Meja {{ $o->nomor_meja }}</b><span class="chip">{{ $o->label }}</span></div>
        <div class="nama">{{ $o->user->name }}</div>
        <div class="muted">Dibayar {{ $o->dibayar_at->format('H:i') }}</div>
        @foreach($o->items as $i)
            <div>{{ $i->jumlah }}x {{ $i->menu->nama_menu }}@if($i->catatan)<br><span class="muted">Catatan: {{ $i->catatan }}</span>@endif</div>
        @endforeach
        <div class="baris"><b>Total</b><b>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</b></div>
        <div class="aksi">
            <form class="inline" method="POST" action="{{ route('admin.status', $o) }}">
                @csrf
                <button class="btn kecil">{{ $o->status === 'diproses' ? 'Tandai siap diambil' : 'Tandai selesai' }}</button>
            </form>
        </div>
        <form method="POST" action="{{ route('admin.batal', $o) }}" class="aksi" onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf
            <input name="alasan" placeholder="Alasan batal (wajib)" maxlength="200" required style="min-height:38px;flex:1">
            <button class="btn bahaya kecil">Batalkan</button>
        </form>
    </div>
@endforeach
</div>

<h2>Menunggu pembayaran</h2>
@forelse($menunggu as $o)
    <div class="baris" style="padding:6px 0;border-bottom:1px solid var(--line)">
        <span>{{ $o->kode_pesanan }} &middot; Meja {{ $o->nomor_meja }} &middot; {{ $o->user->name }}</span>
        <span>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</span>
    </div>
@empty
    <p class="muted">Tidak ada.</p>
@endforelse
@endsection
