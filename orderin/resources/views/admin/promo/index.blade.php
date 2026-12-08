@extends('layouts.admin')
@section('title', 'Kelola Promo')
@section('content')
<h1>Kelola Promo</h1>
<p class="muted">Carousel di halaman menu berganti otomatis setiap 3 detik. Isi hingga 3 slide.</p>

<div class="grid3">
    @for($slot = 1; $slot <= 3; $slot++)
        @php($promo = $promos->get($slot))
        <section class="card promo-admin-card">
            <h2>Slide {{ $slot }}</h2>
            <div class="promo-admin-previews">
                <figure>
                    <div class="promo-admin-preview">
                        @if($promo)
                            <img src="{{ asset('uploads/promos/' . $promo->gambar) }}" alt="Promo slide {{ $slot }} desktop">
                        @else
                            <span>Belum ada foto desktop</span>
                        @endif
                    </div>
                    <figcaption>Desktop</figcaption>
                </figure>
                <figure>
                    <div class="promo-admin-preview">
                        @if($promo && $promo->gambar_mobile)
                            <img src="{{ asset('uploads/promos/' . $promo->gambar_mobile) }}" alt="Promo slide {{ $slot }} mobile">
                        @elseif($promo)
                            <span>Menggunakan foto desktop</span>
                        @else
                            <span>Foto mobile opsional</span>
                        @endif
                    </div>
                    <figcaption>Mobile</figcaption>
                </figure>
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.promo.update', $slot) }}" class="stack">
                @csrf
                <label>Foto desktop (JPG, PNG, WebP; maks 4 MB)
                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" {{ $promo ? '' : 'required' }}>
                </label>
                <label>Foto mobile (opsional)
                    <input type="file" name="gambar_mobile" accept="image/jpeg,image/png,image/webp">
                </label>
                <button class="btn">Simpan slide {{ $slot }}</button>
            </form>
        </section>
    @endfor
</div>
@endsection
