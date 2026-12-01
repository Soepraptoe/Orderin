@extends('layouts.app')
@section('title', 'Bayar')
@section('content')
@php $sisa = max(0, $order->kedaluwarsa_at->timestamp - now()->timestamp); @endphp
<h1>Bayar dengan QRIS</h1>
<div class="card" style="text-align:center">Kode pesanan <b style="font-size:22px">{{ $order->kode_pesanan }}</b> &middot; Meja {{ $order->nomor_meja }}</div>
<div class="qr">QR QRIS<br>(simulasi untuk demo)</div>
<div class="muted" style="text-align:center">Nominal</div>
<div class="nominal">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</div>
<p style="text-align:center">Bayar dalam <b id="hitung">--:--</b></p>
<form method="POST" action="{{ route('bayar.simulasi', $order) }}">
    @csrf
    <button class="btn penuh">Simulasi: saya sudah bayar</button>
</form>
<p class="muted" style="margin-top:8px">Tombol di atas hanya untuk demo. Nanti diganti QRIS sungguhan. Jika waktu habis, pesanan dibatalkan dan stok dikembalikan.</p>
<script>
(function(){
  var sisa = {{ $sisa }};
  var el = document.getElementById('hitung');
  function tampil(){
    var m = String(Math.floor(sisa/60)).padStart(2,'0');
    var s = String(sisa%60).padStart(2,'0');
    el.textContent = m + ':' + s;
  }
  tampil();
  var t = setInterval(function(){
    sisa--;
    if (sisa <= 0) { clearInterval(t); location.reload(); return; }
    tampil();
  }, 1000);
})();
</script>
@endsection
