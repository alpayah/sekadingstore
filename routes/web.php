<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;

// ================= HALAMAN PENGUNJUNG =================
Route::get('/', [TokoController::class, 'index']);
Route::get('/produk/{id}', [TokoController::class, 'detail']);
Route::get('/keranjang', [TokoController::class, 'keranjang']);
Route::post('/keranjang/tambah', [TokoController::class, 'tambahKeranjang']);
Route::post('/keranjang/update', [TokoController::class, 'updateKeranjang']);
Route::post('/keranjang/hapus/{id}', [TokoController::class, 'hapusKeranjang']);
Route::get('/checkout', [TokoController::class, 'checkout']);
Route::post('/checkout', [TokoController::class, 'prosesCheckout']);
Route::get('/pesanan-saya', [TokoController::class, 'pesananSaya']);

// ================= LOGIN DAN REGISTER =================
Route::get('/login', [AuthController::class, 'halamanLogin']);
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::get('/register', [AuthController::class, 'halamanRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::post('/logout', [AuthController::class, 'logout']);

// ================= PROFIL (admin dan pengunjung) =================
Route::get('/profil', [ProfilController::class, 'index']);
Route::post('/profil', [ProfilController::class, 'update']);

// ================= HALAMAN ADMIN =================
Route::get('/admin', [AdminController::class, 'dashboard']);

// kategori
Route::get('/admin/kategori', [KategoriController::class, 'index']);
Route::get('/admin/kategori/tambah', [KategoriController::class, 'tambah']);
Route::post('/admin/kategori/simpan', [KategoriController::class, 'simpan']);
Route::get('/admin/kategori/edit/{id}', [KategoriController::class, 'edit']);
Route::post('/admin/kategori/update/{id}', [KategoriController::class, 'update']);
Route::post('/admin/kategori/hapus/{id}', [KategoriController::class, 'hapus']);

// supplier
Route::get('/admin/supplier', [SupplierController::class, 'index']);
Route::get('/admin/supplier/tambah', [SupplierController::class, 'tambah']);
Route::post('/admin/supplier/simpan', [SupplierController::class, 'simpan']);
Route::get('/admin/supplier/edit/{id}', [SupplierController::class, 'edit']);
Route::post('/admin/supplier/update/{id}', [SupplierController::class, 'update']);
Route::post('/admin/supplier/hapus/{id}', [SupplierController::class, 'hapus']);

// produk
Route::get('/admin/produk', [ProdukController::class, 'index']);
Route::get('/admin/produk/tambah', [ProdukController::class, 'tambah']);
Route::post('/admin/produk/simpan', [ProdukController::class, 'simpan']);
Route::get('/admin/produk/edit/{id}', [ProdukController::class, 'edit']);
Route::post('/admin/produk/update/{id}', [ProdukController::class, 'update']);
Route::post('/admin/produk/hapus/{id}', [ProdukController::class, 'hapus']);

// penjualan
Route::get('/admin/penjualan', [PenjualanController::class, 'index']);
Route::get('/admin/penjualan/detail/{id}', [PenjualanController::class, 'detail']);
