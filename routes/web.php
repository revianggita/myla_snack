<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\NotifikasiPelangganController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\AdminTestimoniController;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==========================================
// KATEGORI
// ==========================================

Route::get('/kategori/{id}', [KategoriController::class, 'show'])
    ->name('kategori.show');


// ==========================================
// PRODUK
// ==========================================

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.show');


// ==========================================
// LOGIN, LOGOUT, DAN REGISTER
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');


// ==========================================
// ROUTE ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // Manajemen produk
        Route::resource('produk', AdminProdukController::class)
            ->except(['show']);

        // Manajemen kategori
        Route::resource('kategori', AdminKategoriController::class)
            ->except(['show']);

        // Manajemen pesanan
        Route::get('/pesanan', [AdminPesananController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])
            ->name('pesanan.show');

        Route::put('/pesanan/{id}', [AdminPesananController::class, 'update'])
            ->name('pesanan.update');

        // Manajemen testimoni
        Route::get('/testimoni', [AdminTestimoniController::class, 'index'])
            ->name('testimoni.index');

        Route::put('/testimoni/{id}', [AdminTestimoniController::class, 'update'])
            ->name('testimoni.update');

        // Pengaduan pelanggan
        Route::get('/pengaduan', [PengaduanController::class, 'adminIndex'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/{id}', [PengaduanController::class, 'adminShow'])
            ->name('pengaduan.show');

        Route::put('/pengaduan/{id}', [PengaduanController::class, 'adminUpdate'])
            ->name('pengaduan.update');
    });


// ==========================================
// ROUTE PELANGGAN
// ==========================================

Route::middleware(['auth'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {

        // Voucher pelanggan
        Route::get('/voucher', [VoucherController::class, 'index'])
            ->name('voucher.index');

        // Keranjang pelanggan
        Route::get('/keranjang', [KeranjangController::class, 'index'])
            ->name('keranjang.index');

        Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])
            ->name('keranjang.tambah');

        Route::patch('/keranjang/update/{id}', [KeranjangController::class, 'update'])
            ->name('keranjang.update');

        Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])
            ->name('keranjang.hapus');

        // Checkout pelanggan
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout/konfirmasi', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        // Pembayaran
        Route::get('/pembayaran/{id}', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        // Pengaduan pelanggan
        Route::get('/pengaduan', [PengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/buat', [PengaduanController::class, 'create'])
            ->name('pengaduan.create');

        Route::post('/pengaduan', [PengaduanController::class, 'store'])
            ->name('pengaduan.store');

        // Notifikasi pelanggan
        Route::get('/notifikasi', [
            NotifikasiPelangganController::class,
            'index'
        ])->name('notifikasi.index');

        Route::post('/notifikasi/{id}/baca', [
            NotifikasiPelangganController::class,
            'baca'
        ])->name('notifikasi.baca');

        Route::post('/notifikasi/baca-semua', [
            NotifikasiPelangganController::class,
            'bacaSemua'
        ])->name('notifikasi.bacaSemua');

        //Testimoni

        Route::get('/testimoni', [TestimoniController::class, 'index'])
            ->name('testimoni.index');

        Route::post('/testimoni', [TestimoniController::class, 'store'])
            ->name('testimoni.store');

        Route::put('/testimoni/{id}', [AdminTestimoniController::class, 'update'])
            ->name('testimoni.update');
    });
