# ORDERIN!

Aplikasi pemesanan makanan dan minuman kantin berbasis **Laravel 10**, **MySQL**, dan **Vite** (dirancang agar juga kompatibel dengan Laravel 11/12).

---

## Daftar Isi

1. [Prasyarat Sistem](#prasyarat-sistem)
2. [Cara Menjalankan Project (`orderin/`)](#cara-menjalankan-project-orderin)
3. [Cara Memasang Kode ke Project Laravel Baru (`orderin-kode/`)](#cara-memasang-kode-ke-project-laravel-baru-orderin-kode)
4. [Akun Default & Alur Uji Coba](#akun-default--alur-uji-coba)
5. [Rute & Halaman Utama](#rute--halaman-utama)
6. [Catatan Hosting (InfinityFree)](#catatan-hosting-infinityfree)
7. [Asumsi Sistem Saat Ini](#asumsi-sistem-saat-ini)
8. [Troubleshooting](#troubleshooting)

---

## Prasyarat Sistem

Pastikan komponen berikut sudah terpasang di perangkat:

- **PHP `^8.1`** (disarankan PHP 8.2 / 8.3) beserta ekstensi:
  - `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`
- **Composer**
- **MySQL** atau **MariaDB** (dengan engine **InnoDB**)
- **Node.js & npm** (untuk build aset Vite di `orderin/`)

Contoh instalasi cepat di Ubuntu / Linux Mint:

```bash
sudo apt update
sudo apt install -y php8.3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-bcmath php8.3-mysql composer mysql-server nodejs npm
```

---

## Cara Menjalankan Project (`orderin/`)

### 1. Clone Repository & Masuk ke Folder Project

```bash
git clone https://github.com/Soepraptoe/Orderin.git
cd Orderin/orderin
```

### 2. Install Dependensi PHP & Frontend

```bash
composer install
npm install
```

### 3. Konfigurasi `.env`

Salin `.env.example` menjadi `.env`, lalu generate application key:

```bash
cp .env.example .env
php artisan key:generate
```

Pastikan pengaturan berikut di `.env` (dan timezone di `config/app.php` atau `APP_TIMEZONE=Asia/Jakarta` untuk Laravel 11/12):

```env
APP_URL=http://localhost:8000
SESSION_DRIVER=file
```

> **Catatan:** `SESSION_DRIVER=file` penting terutama jika memakai Laravel 11/12 (default `database` membutuhkan tabel session tambahan).

### 4. Setup Database MySQL

Aktifkan service MySQL (`sudo systemctl enable --now mysql`), lalu buat database dan user:

```bash
sudo mysql
```

```sql
CREATE DATABASE orderin;
CREATE USER 'orderin_user'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON orderin.* TO 'orderin_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Sesuaikan koneksi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=orderin
DB_USERNAME=orderin_user
DB_PASSWORD=password123
```

### 5. Migrasi, Seeder & Build Frontend

```bash
php artisan migrate --seed
npm run build
```

*(Gunakan `npm run dev` di terminal terpisah jika sedang mengedit tampilan dan butuh hot-reload.)*

### 6. Jalankan Server

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Akses melalui browser: **`http://127.0.0.1:8000`**

---

## Cara Memasang Kode ke Project Laravel Baru (`orderin-kode/`)

Jika kamu ingin memasang kode `ORDERIN!` ke project Laravel 10/11/12 yang masih kosong secara manual:

1. **Salin isi folder `orderin-kode/` ke root project Laravel:**
   - `app/`, `database/`, `resources/views/` → **tambahkan** file baru ke folder yang sudah ada.
   - `routes/web.php` → **timpa** file bawaan.
   - `database/seeders/DatabaseSeeder.php` → **timpa** file bawaan.
   - *(Opsional)* Hapus `resources/views/welcome.blade.php` karena tidak dipakai.
2. **Atur `.env` & timezone:**
   - Set `APP_URL=http://localhost:8000`, koneksi `DB_*`, dan `SESSION_DRIVER=file`.
   - Di `config/app.php`, ubah `'timezone' => 'UTC'` menjadi `'timezone' => 'Asia/Jakarta'` (atau `APP_TIMEZONE=Asia/Jakarta` di Laravel 11/12).
3. **Jalankan migrasi, seeder, dan server:**
   ```bash
   php artisan migrate --seed
   php artisan serve --host=0.0.0.0 --port=8000
   ```

---

## Akun Default & Alur Uji Coba

### Akun Admin Bawaan (dari `DatabaseSeeder`)

- **Email:** `admin@orderin.test`
- **Password:** `admin12345`

> **Penting:** Segera ganti password akun admin sebelum digunakan di lingkungan produksi.

### Mencoba Alur Pemesanan

1. Buka `http://127.0.0.1:8000/m/5` (simulasi scan QR meja 5) di browser atau HP.
2. Daftar akun pelanggan (nama + email), pilih menu, lalu **Checkout** dan klik **"Simulasi: saya sudah bayar"**.
3. Buka `/admin` (atau `/admin/login`) di tab lain dan masuk sebagai admin untuk melihat pesanan masuk pada **Dashboard pemantauan**, lalu ubah statusnya menjadi **Siap diambil** hingga **Selesai**.
4. Cek halaman `/admin/laporan` dan `/admin/menu` untuk laporan penjualan dan pengaturan stok.

---

## Rute & Halaman Utama

- **Pelanggan:**
  - `/m/{meja}` — Scan QR meja (nomor meja `1–50`)
  - `/login` & `/daftar` — Masuk dan pendaftaran akun pelanggan
  - `/menu` — Daftar menu & pemesanan
  - `/keranjang` — Keranjang & checkout
  - `/riwayat` — Riwayat pesanan
- **Admin:**
  - `/admin` — Dashboard pemantauan (KPI harian, stok menipis, menu terlaris, aktivitas terbaru, dan antrean pesanan masuk)
  - `/admin/laporan` — Laporan pendapatan & penjualan harian
  - `/admin/menu` — Kelola menu, harga, gambar, dan stok
  - `/admin/promo` — Kelola banner promo

---

## Catatan Hosting (InfinityFree)

- Jalankan migrasi di lokal, lalu **ekspor database** dan **impor lewat phpMyAdmin**.
- Foto menu disimpan langsung di `public/uploads/menu` (tidak menggunakan `storage:link`). Pastikan folder tersebut ada dan memiliki izin tulis (*writable*).
- Pastikan seluruh tabel menggunakan engine **InnoDB** (dibutuhkan untuk pengamanan/penguncian stok saat transaksi).
- Karena tidak ada cron di hosting gratis, pesanan yang kedaluwarsa dibereskan otomatis setiap kali halaman menu atau pesanan dibuka.

---

## Asumsi Sistem Saat Ini

- **Pembayaran (OQ-1):** Masih berupa **simulasi** (tombol konfirmasi), belum terintegrasi QRIS sungguhan.
- **Autentikasi (OQ-2):** Email yang sudah terdaftar langsung masuk tanpa verifikasi email (khusus demo).
- **Proses Pesanan (OQ-3):** Tanpa ACC manual; stok langsung dikunci saat checkout dan admin dapat membatalkan pesanan jika diperlukan.
- **Batas Waktu Bayar (OQ-4):** 10 menit (`MENIT_BAYAR` di `PembeliController`).
- **Nomor Meja (OQ-5):** Rentang `1–50` (`MAKS_MEJA` di `PembeliController`).
- **Pembaruan Status:** Halaman status pembeli dan dashboard/pesanan admin diperbarui lewat *auto-refresh* berkala (5 detik dan 10 detik), bukan WebSocket.

---

## Troubleshooting

- **Tampilan berantakan / CSS tidak termuat setelah `git pull`:**
  ```bash
  npm run build
  php artisan view:clear
  ```
- **Error `500 | SERVER ERROR` saat pertama kali dibuka:**
  Pastikan file `.env` sudah dibuat dan `php artisan key:generate` sudah dijalankan.
- **Error `SQLSTATE[HY000] [2002] Connection refused`:**
  Pastikan service MySQL/MariaDB sedang berjalan dan konfigurasi `DB_*` di `.env` sudah sesuai.

