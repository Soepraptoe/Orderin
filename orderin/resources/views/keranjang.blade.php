@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h1>Keranjang</h1>
@unless(session('meja'))
    <p class="muted">Scan QR di meja untuk mengisi nomor meja otomatis sebelum checkout.</p>
@endunless
@if(empty($baris))
    <p>Keranjang masih kosong.</p>
    <a class="btn penuh" href="{{ route('menu') }}">Pilih menu</a>
@else
<form method="POST" action="{{ route('keranjang.simpan') }}" class="stack">
    @csrf
    @foreach($baris as $b)
        <div class="card">
            <div class="baris"><span class="nama">{{ $b['menu']->nama_menu }}</span><span>Rp {{ number_format($b['menu']->harga, 0, ',', '.') }}</span></div>
            <label>Jumlah (0 untuk hapus)
                <input type="number" min="0" max="{{ $b['menu']->stok }}" name="items[{{ $b['menu']->id }}][qty]" value="{{ $b['qty'] }}" inputmode="numeric">
            </label>
            <label>Catatan (opsional)
                <input maxlength="200" name="items[{{ $b['menu']->id }}][catatan]" value="{{ $b['catatan'] }}" placeholder="Contoh: tanpa es">
            </label>
        </div>
    @endforeach
    <div class="baris"><b>Total</b><b>Rp {{ number_format($total, 0, ',', '.') }}</b></div>
    <button class="btn penuh" name="aksi" value="checkout" {{ session('meja') ? '' : 'disabled' }}>Checkout</button>
    <button class="btn ghost penuh" name="aksi" value="perbarui">Perbarui keranjang</button>
</form>
<p class="muted" style="margin-top:12px"><a href="{{ route('menu') }}">Tambah menu lain</a></p>
@endif
@endsection