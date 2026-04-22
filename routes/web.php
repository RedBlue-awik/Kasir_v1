<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'indexLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
Route::get('/register', [AuthController::class, 'indexRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir');
    Route::get('/kasir/cari', [KasirController::class, 'cari'])->name('kasir.cari');
    Route::post('/kasir/bayar', [KasirController::class, 'bayar'])->name('kasir.bayar');

    Route::get('produk', [ProdukController::class, 'index'])->name('produk');
    Route::get('produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
    Route::get('produk/cari', [ProdukController::class, 'cari'])->name('produk.cari');
    Route::post('produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('produk', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('produk', [ProdukController::class, 'destroy'])->name('produk.destroy');

    Route::get('kategori', [KategoriController::class, 'index'])->name('kategori');
    Route::post('kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('kategori', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('kategori', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan');
    Route::get('/pelanggan/cari', [PelangganController::class, 'cari'])->name('pelanggan.cari');
    Route::get('/pelanggan/{id}', [PelangganController::class, 'show'])->name('pelanggan.detail');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::put('/pelanggan', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    Route::post('pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::put('pengguna', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::delete('pengguna', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

    Route::get('stok', [StokController::class, 'index'])->name('stok');
    Route::post('stok/adjust', [StokController::class, 'adjust'])->name('stok.adjust');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');

    Route::get('/barcode', [BarcodeController::class, 'index'])->name('barcode');
    Route::get('/barcode/cetak', [BarcodeController::class, 'cetak'])->name('barcode.cetak');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('laporan/data', [LaporanController::class, 'data'])->name('laporan.data');

});

