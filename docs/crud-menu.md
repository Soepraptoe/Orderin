CRUD menu Orderin

Fitur Kelola menu memungkinkan admin menambah menu, melihat daftar menu,
mengubah harga dan stok, serta menonaktifkan menu. Untuk mencoba alurnya,
login sebagai admin lalu buka `/admin/menu`. Gunakan menu contoh khusus demo.

| Operasi | Langkah demo | Hasil yang diharapkan | Hasil saat dicoba |
|---|---|---|---|
| Create | Klik Tambah menu. Isi nama “Es Teh Demo”, kategori “Minuman”, harga 5000, dan stok 10. Simpan. | Kembali ke daftar menu dan muncul pesan “Menu ditambahkan.” | |
| Read | Cari “Es Teh Demo” di halaman Kelola menu. | Nama, harga, stok, dan status menu dapat dilihat. | |
| Update | Klik Ubah pada “Es Teh Demo”. Ganti harga menjadi 6000 dan stok menjadi 8, lalu simpan. | Muncul pesan “Menu diperbarui.” Harga dan stok baru terlihat di daftar. | |
| Delete secara fungsional | Klik Nonaktifkan pada “Es Teh Demo”. | Baris menu tetap ada dengan status Nonaktif. Tombol berubah menjadi Aktifkan. | |

## Hubungan tombol dengan kode Laravel

Rute ada di `orderin/routes/web.php`. Logika pengelolaan menu ada di
`orderin/app/Http/Controllers/AdminMenuController.php`.

| Aksi | Rute | Method controller | Yang dilakukan |
|---|---|---|---|
| Buka daftar | GET /admin/menu | index() | Mengambil data menu dan menampilkannya di halaman admin. |
| Tambah | POST /admin/menu | store() | Membuat objek Menu baru, lalu memanggil simpan(). |
| Ubah | POST /admin/menu/{menu} | update() | Memanggil simpan() untuk memperbarui menu yang dipilih. |
| Nonaktifkan atau aktifkan | POST /admin/menu/{menu}/toggle | toggle() | Membalik nilai is_active agar status menu berubah dan riwayat pesanan tetap terjaga. |

Method `simpan()` dipakai bersama oleh `store()` dan `update()`. Nama dan
kategori wajib diisi. Harga dan stok harus berupa bilangan bulat minimal 0.
Setelah validasi berhasil, `$menu->fill($data)->save()` menyimpan perubahan.
