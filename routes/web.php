<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarginController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReturController;

// Autentikasi (Publik)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/logout', [AuthController::class, 'logout']);

// Dashboard (Semua Role yang sudah login: 1=Super Admin, 2=Kasir, 3=Admin, 4=Staff Gudang, 5=Owner)
Route::middleware(['role:1,2,3,4,5'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
});

// Khusus Super Admin (1): Master Role, Master User, & Bypass Stok Awal
Route::middleware(['role:1'])->group(function () {
    Route::get('/role', [RoleController::class, 'index']);
    Route::get('/role/tambah', [RoleController::class, 'create']);
    Route::post('/role/simpan', [RoleController::class, 'store']);
    Route::get('/role/edit/{id}', [RoleController::class, 'edit']);
    Route::post('/role/update/{id}', [RoleController::class, 'update']);
    Route::get('/role/hapus/{id}', [RoleController::class, 'destroy']);

    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/tambah', [UserController::class, 'create']);
    Route::post('/user/simpan', [UserController::class, 'store']);
    Route::get('/user/edit/{id}', [UserController::class, 'edit']);
    Route::post('/user/update/{id}', [UserController::class, 'update']);
    Route::get('/user/hapus/{id}', [UserController::class, 'destroy']);

    Route::post('/kartu-stok/simpan', [KartuStokController::class, 'store']);
});

// Super Admin (1) & Admin (3): Master Vendor, Satuan, Barang
Route::middleware(['role:1,3'])->group(function () {
    Route::get('/vendor', [VendorController::class, 'index']);
    Route::get('/vendor/tambah', [VendorController::class, 'create']);
    Route::post('/vendor/simpan', [VendorController::class, 'store']);
    Route::get('/vendor/edit/{id}', [VendorController::class, 'edit']);
    Route::post('/vendor/update/{id}', [VendorController::class, 'update']);
    Route::get('/vendor/hapus/{id}', [VendorController::class, 'destroy']);

    Route::get('/satuan', [SatuanController::class, 'index']);
    Route::get('/satuan/tambah', [SatuanController::class, 'create']);
    Route::post('/satuan/simpan', [SatuanController::class, 'store']);
    Route::get('/satuan/edit/{id}', [SatuanController::class, 'edit']);
    Route::post('/satuan/update/{id}', [SatuanController::class, 'update']);
    Route::get('/satuan/hapus/{id}', [SatuanController::class, 'destroy']);

    Route::get('/barang', [BarangController::class, 'index']);
    Route::get('/barang/tambah', [BarangController::class, 'create']);
    Route::post('/barang/simpan', [BarangController::class, 'store']);
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit']);
    Route::post('/barang/update/{id}', [BarangController::class, 'update']);
    Route::get('/barang/hapus/{id}', [BarangController::class, 'destroy']);
});

// Super Admin (1), Admin (3), Owner (5): Master Margin Penjualan
Route::middleware(['role:1,3,5'])->group(function () {
    Route::get('/margin', [MarginController::class, 'index']);
    Route::get('/margin/tambah', [MarginController::class, 'create']);
    Route::post('/margin/simpan', [MarginController::class, 'store']);
    Route::get('/margin/edit/{id}', [MarginController::class, 'edit']);
    Route::post('/margin/update/{id}', [MarginController::class, 'update']);
    Route::get('/margin/hapus/{id}', [MarginController::class, 'destroy']);
    Route::get('/margin/aktifkan/{id}', [MarginController::class, 'aktifkan']);
});

// Super Admin (1), Admin (3), Staff Gudang (4): Transaksi Pengadaan & Penerimaan
Route::middleware(['role:1,3,4'])->group(function () {
    Route::get('/pengadaan', [PengadaanController::class, 'index']);
    Route::get('/pengadaan/tambah', [PengadaanController::class, 'create']);
    Route::post('/pengadaan/simpan', [PengadaanController::class, 'store']);
    Route::get('/pengadaan/detail/{id}', [PengadaanController::class, 'show']);
    Route::get('/pengadaan/hapus/{id}', [PengadaanController::class, 'destroy']);

    Route::get('/penerimaan', [PenerimaanController::class, 'index']);
    Route::get('/penerimaan/tambah', [PenerimaanController::class, 'create']);
    Route::post('/penerimaan/simpan', [PenerimaanController::class, 'store']);
    Route::get('/penerimaan/detail/{id}', [PenerimaanController::class, 'show']);
});

// Super Admin (1), Kasir (2), Admin (3), Owner (5): Transaksi Penjualan / Kasir
Route::middleware(['role:1,2,3,5'])->group(function () {
    Route::get('/kasir', [PenjualanController::class, 'index']);
    Route::post('/kasir/simpan', [PenjualanController::class, 'store']);

    Route::get('/penjualan', [PenjualanController::class, 'index']);
    Route::get('/penjualan/tambah', [PenjualanController::class, 'create']);
    Route::post('/penjualan/simpan', [PenjualanController::class, 'store']);
    Route::get('/penjualan/detail/{id}', [PenjualanController::class, 'show']);
});

// Super Admin (1), Admin (3), Staff Gudang (4), Owner (5): Kartu Stok & Lihat Retur
Route::middleware(['role:1,3,4,5'])->group(function () {
    Route::get('/kartu-stok', [KartuStokController::class, 'index']);
    Route::get('/retur', [ReturController::class, 'index']);
});

// Super Admin (1), Admin (3), Staff Gudang (4): Eksekusi Simpan Retur
Route::middleware(['role:1,3,4'])->group(function () {
    Route::post('/retur', [ReturController::class, 'store']);
    Route::post('/retur/simpan', [ReturController::class, 'store']);
});
