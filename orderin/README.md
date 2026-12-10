# ORDERIN!

Aplikasi pemesanan makanan dan minuman kantin berbasis **Laravel 10**, **MySQL**, dan **Vite**.

---

## Prasyarat

Pastikan komponen berikut sudah terpasang di perangkat kamu:

- **PHP `^8.1`** (disarankan PHP 8.2 / 8.3) beserta ekstensi:
  - `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`
- **Composer**
- **MySQL** atau **MariaDB**
- **Node.js & npm**

Contoh instalasi cepat di Ubuntu / Linux Mint:

```bash
sudo apt update
sudo apt install -y php8.3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-bcmath php8.3-mysql composer mysql-server nodejs npm
```

---

## Panduan Instalasi (Dari Awal Clone)

### 1. Clone Repository

```bash
git clone https://github.com/Soepraptoe/Orderin.git
cd Orderin
```

### 2. Install Dependensi PHP & Frontend

```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)

Salin file `.env.example` menjadi `.env`, lalu generate application key:

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database MySQL

Pastikan service MySQL sudah berjalan (`sudo systemctl enable --now mysql`), lalu buat database dan user baru:

```bash
sudo mysql
```

Jalankan query berikut di prompt MySQL:

```sql
CREATE DATABASE orderin;
CREATE USER 'orderin_user'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON orderin.* TO 'orderin_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Sesuaikan bagian database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=orderin
DB_USERNAME=orderin_user
DB_PASSWORD=password123
```

### 5. Migrasi & Seeder Data Awal

Jalankan migrasi tabel dan isi data awal (akun admin & contoh menu):

```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Aset Frontend (Vite)

```bash
npm run build
```

*(Jika sedang mengembangkan tampilan secara aktif dan butuh hot-reload, jalankan `npm run dev` di terminal terpisah.)*

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses: **`http://127.0.0.1:8000`**

---

## Akun Default & Rute Penting

### Akun Admin Bawaan (dari `DatabaseSeeder`)

- **Email:** `admin@orderin.test`
- **Password:** `admin12345`

> **Catatan:** Segera ganti password akun admin sebelum digunakan di lingkungan produksi.

### Halaman Utama

- **Pelanggan:**
  - `/login` — Halaman masuk
  - `/daftar` — Pendaftaran akun pelanggan
  - `/menu` — Daftar menu & pemesanan
  - `/keranjang` — Keranjang & checkout
  - `/riwayat` — Riwayat pesanan
- **Admin:**
  - `/admin` — Dashboard pemantauan & pesanan masuk
  - `/admin/laporan` — Laporan penjualan harian
  - `/admin/menu` — Kelola menu & stok
  - `/admin/promo` — Kelola banner promo

---

## Troubleshooting

- **Tampilan berantakan / CSS tidak termuat setelah `git pull`:**
  Jalankan ulang build Vite dan bersihkan cache view:
  ```bash
  npm run build
  php artisan view:clear
  ```
- **Error `500 | SERVER ERROR` saat pertama kali dibuka:**
  Pastikan file `.env` sudah dibuat dan `php artisan key:generate` sudah dijalankan.
- **Error `SQLSTATE[HY000] [2002] Connection refused`:**
  Pastikan service MySQL/MariaDB sedang berjalan dan konfigurasi `DB_*` di `.env` sudah benar.
