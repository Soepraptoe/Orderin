<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPromoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembeliController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('menu'));

// Pembeli
Route::get('/m/{meja}', [PembeliController::class, 'scan'])->name('scan');
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar.form');
Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar');
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('keluar');

Route::middleware('auth')->group(function () {
    Route::get('/menu', [PembeliController::class, 'menu'])->name('menu');
    Route::post('/keranjang/tambah', [PembeliController::class, 'tambah'])->name('keranjang.tambah');
    Route::get('/keranjang', [PembeliController::class, 'keranjang'])->name('keranjang');
    Route::post('/keranjang', [PembeliController::class, 'simpanKeranjang'])->name('keranjang.simpan');
    Route::get('/bayar/{order}', [PembeliController::class, 'bayar'])->name('bayar');
    Route::post('/bayar/{order}/simulasi', [PembeliController::class, 'simulasiBayar'])->name('bayar.simulasi');
    Route::get('/pesanan/{order}', [PembeliController::class, 'status'])->name('status');
    Route::get('/riwayat', [PembeliController::class, 'riwayat'])->name('riwayat');
});

// Admin login uses the shared login form while keeping the admin URL available.
Route::get('/admin/login', [AuthController::class, 'formLogin'])->name('admin.login');

Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'pesanan'])->name('pesanan');
    Route::post('/pesanan/{order}/status', [AdminController::class, 'ubahStatus'])->name('status');
    Route::post('/pesanan/{order}/batal', [AdminController::class, 'batal'])->name('batal');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::get('/menu', [AdminMenuController::class, 'index'])->name('menu');
    Route::get('/menu/baru', [AdminMenuController::class, 'create'])->name('menu.baru');
    Route::post('/menu', [AdminMenuController::class, 'store'])->name('menu.simpan');
    Route::get('/menu/{menu}/ubah', [AdminMenuController::class, 'edit'])->name('menu.ubah');
    Route::post('/menu/{menu}', [AdminMenuController::class, 'update'])->name('menu.perbarui');
    Route::post('/menu/{menu}/toggle', [AdminMenuController::class, 'toggle'])->name('menu.toggle');
    Route::get('/promo', [AdminPromoController::class, 'index'])->name('promo');
    Route::post('/promo/{slot}', [AdminPromoController::class, 'update'])->where('slot', '[1-3]')->name('promo.update');
});
