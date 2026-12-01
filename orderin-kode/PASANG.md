# Cara memasang kode ORDERIN! ke project Laravel

Kode ini ditulis untuk Laravel 10 (juga dirancang agar jalan di 11/12), tanpa paket tambahan dan tanpa build frontend.

## 1. Salin file
Salin isi folder ini ke root project Laravel kalian, gabungkan dengan folder yang sudah ada:

- `app/` , `database/` , `resources/views/` : tambahkan file baru
- `routes/web.php` : **timpa** file bawaan
- `database/seeders/DatabaseSeeder.php` : **timpa** file bawaan

Hapus `resources/views/welcome.blade.php` kalau mau (tidak dipakai).

## 2. Atur `.env`
```
APP_URL=http://localhost:8000
DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
SESSION_DRIVER=file
```
`SESSION_DRIVER=file` penting (Laravel 11/12 default ke `database`, itu butuh tabel tambahan).

Di `config/app.php`, ubah `'timezone' => 'UTC'` menjadi `'timezone' => 'Asia/Jakarta'` (Laravel 11/12: bisa lewat `APP_TIMEZONE=Asia/Jakarta` di `.env`).

## 3. Jalankan
```
php artisan migrate --seed
php artisan serve --host=0.0.0.0 --port=8000
```
Akun admin: `admin@orderin.test` / `admin12345` (login di `/admin/login`). Ganti password ini.

## 4. Coba alur
1. Buka `http://localhost:8000/m/5` (QR meja 5) di HP atau browser.
2. Daftar (nama + email), pilih menu, Checkout, klik "Simulasi: saya sudah bayar".
3. Buka `/admin/login` di tab lain, lihat pesanan masuk dengan nomor meja, ubah status ke Siap diambil.
4. Cek `/admin/laporan` dan `/admin/menu`.

## 5. Catatan untuk hosting InfinityFree
- Migrasi dijalankan di lokal, lalu ekspor database dan impor lewat phpMyAdmin.
- Foto menu disimpan di `public/uploads/menu` (bukan `storage:link`). Folder itu harus ada dan bisa ditulis.
- Tabel dibuat dengan engine InnoDB (dibutuhkan pengamanan stok). Cek di phpMyAdmin bahwa tipe tabelnya InnoDB.
- Tidak ada cron: pesanan yang kedaluwarsa dibereskan saat halaman menu/pesanan dibuka.

## Asumsi yang dipakai (lihat PRD)
- OQ-1: pembayaran masih **simulasi** (tombol), belum QRIS sungguhan.
- OQ-2: email yang sudah terdaftar langsung masuk tanpa verifikasi (hanya untuk demo).
- OQ-3: tidak ada ACC manual. Stok dikunci saat checkout, admin bisa membatalkan.
- OQ-4: batas bayar 10 menit (`MENIT_BAYAR` di `PembeliController`).
- OQ-5: nomor meja 1-50 (`MAKS_MEJA` di `PembeliController`).
- Halaman status dan pesanan admin diperbarui lewat refresh otomatis (5 dan 10 detik), bukan WebSocket.
