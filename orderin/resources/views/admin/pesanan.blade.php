@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('head')<meta http-equiv="refresh" content="10">@endsection
@section('content')
<div class="dash-head">
    <div>
        <h1>Dashboard pemantauan</h1>
        <p class="muted">Memuat ulang otomatis tiap 10 detik &middot; Pembaruan {{ now()->format('H:i:s') }}</p>
    </div>
    <div class="aksi" style="margin-top:0">
        <a href="{{ route('admin.menu') }}" class="btn ghost kecil">Kelola menu ({{ $ringkasan['menu_aktif'] }}/{{ $ringkasan['menu_total'] }})</a>
        <a href="{{ route('admin.laporan') }}" class="btn kecil">Laporan harian</a>
    </div>
</div>

<div class="dash-stats">
    <div class="dash-stat highlight">
        <span class="dash-stat-label">Pendapatan hari ini</span>
        <span class="dash-stat-value">Rp {{ number_format($ringkasan['pendapatan_hari_ini'], 0, ',', '.') }}</span>
        <span class="dash-stat-sub">{{ $ringkasan['pesanan_hari_ini'] }} pesanan terbayar</span>
    </div>
    <div class="dash-stat">
        <span class="dash-stat-label">Pesanan aktif</span>
        <span class="dash-stat-value">{{ $aktif->count() }}</span>
        <span class="dash-stat-sub">{{ $ringkasan['diproses'] }} diproses &middot; {{ $ringkasan['siap_diambil'] }} siap diambil</span>
    </div>
    <div class="dash-stat">
        <span class="dash-stat-label">Menunggu pembayaran</span>
        <span class="dash-stat-value">{{ $ringkasan['menunggu_jumlah'] }}</span>
        <span class="dash-stat-sub">Total Rp {{ number_format($ringkasan['menunggu_nominal'], 0, ',', '.') }}</span>
    </div>
    <div class="dash-stat">
        <span class="dash-stat-label">Selesai hari ini</span>
        <span class="dash-stat-value">{{ $ringkasan['selesai_hari_ini'] }}</span>
        <span class="dash-stat-sub">{{ $ringkasan['batal_hari_ini'] }} dibatalkan hari ini</span>
    </div>
</div>

<div class="dash-panels">
    <section class="dash-panel">
        <div class="dash-panel-head">
            <h2>Pantauan stok menu</h2>
            <a href="{{ route('admin.menu') }}" class="dash-panel-link">Atur stok</a>
        </div>
        @if($stokMenipis->isEmpty())
            <div class="dash-empty">Semua stok menu aktif aman (&gt; 5 porsi).</div>
        @else
            <div class="dash-list">
                @foreach($stokMenipis as $m)
                    <div class="dash-row">
                        <a href="{{ route('admin.menu.ubah', $m) }}" style="text-decoration:none;font-weight:600">{{ $m->nama_menu }}</a>
                        <span class="dash-badge {{ $m->stok === 0 ? 'danger' : 'warn' }}">
                            {{ $m->stok === 0 ? 'Habis' : 'Sisa ' . $m->stok }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="dash-panel">
        <div class="dash-panel-head">
            <h2>Terlaris hari ini</h2>
            <a href="{{ route('admin.laporan') }}" class="dash-panel-link">Detail</a>
        </div>
        @if($menuTerlaris->isEmpty())
            <div class="dash-empty">Belum ada menu terjual hari ini.</div>
        @else
            <div class="dash-list">
                @foreach($menuTerlaris as $t)
                    <div class="dash-row">
                        <span><b>{{ $t->jumlah }}x</b> {{ $t->nama_menu }}</span>
                        <span class="muted" style="margin:0">Rp {{ number_format($t->pendapatan, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="dash-panel">
        <div class="dash-panel-head">
            <h2>Aktivitas terbaru</h2>
            <span class="muted" style="margin:0;font-size:12px">Hari ini</span>
        </div>
        @if($riwayatTerbaru->isEmpty())
            <div class="dash-empty">Belum ada pesanan selesai atau dibatalkan hari ini.</div>
        @else
            <div class="dash-list">
                @foreach($riwayatTerbaru as $r)
                    <div class="dash-row">
                        <div>
                            <b>{{ $r->kode_pesanan }}</b>
                            <span class="muted" style="margin:0">&middot; {{ $r->user->name }}</span>
                        </div>
                        <span class="dash-badge {{ $r->status === 'selesai' ? 'ok' : ($r->status === 'dibatalkan' ? 'danger' : '') }}">
                            {{ $r->label }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>

<h2>Pesanan masuk</h2>
@if($aktif->isEmpty())
    <div class="dash-empty">Belum ada pesanan yang perlu diproses saat ini.</div>
@else
    <div class="grid3">
    @foreach($aktif as $o)
        <div class="card">
            <div class="baris"><b style="font-size:18px">{{ $o->kode_pesanan }}</b><span class="chip">{{ $o->label }}</span></div>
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
@endif

<h2>Menunggu pembayaran</h2>
@forelse($menunggu as $o)
    <div class="baris" style="padding:8px 0;border-bottom:1px solid var(--line)">
        <span><b>{{ $o->kode_pesanan }}</b> &middot; {{ $o->user->name }} <span class="muted" style="margin:0">(batas {{ $o->kedaluwarsa_at->format('H:i') }})</span></span>
        <span><b>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</b></span>
    </div>
@empty
    <div class="dash-empty">Tidak ada pesanan yang menunggu pembayaran.</div>
@endforelse
@endsection
