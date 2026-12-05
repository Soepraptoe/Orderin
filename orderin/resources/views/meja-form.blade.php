<form method="POST" action="{{ route('meja.simpan') }}" class="card" style="margin:8px 0;flex-direction:row;align-items:flex-end;gap:10px">
    @csrf
    <label style="flex:1">Nomor meja Anda
        <input type="number" name="meja" min="1" max="50" inputmode="numeric" value="{{ session('meja') }}" placeholder="Contoh: 5" required>
    </label>
    <button class="btn">Simpan</button>
</form>