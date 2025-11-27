<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\JenisProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProses']);

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'dashboard'])->group(function () {

    // route produk
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');        // GET
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');        // POST
Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');  // PUT
Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy'); // DELETE


// route jenisproduk
Route::get('/jenisproduk', [JenisProdukController::class, 'index'])->name('jenisproduk.index');
Route::get('/jenisproduk/create', [JenisProdukController::class, 'create'])->name('jenisproduk.create');
Route::post('/jenisproduk', [JenisProdukController::class, 'store'])->name('jenisproduk.store');
Route::get('/jenisproduk/{id}/edit', [JenisProdukController::class, 'edit'])->name('jenisproduk.edit');
Route::put('/jenisproduk/{id}', [JenisProdukController::class, 'update'])->name('jenisproduk.update');
Route::delete('/jenisproduk/{id}', [JenisProdukController::class, 'destroy'])->name('jenisproduk.destroy');


// route pelanggan
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');


// route penjualan
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{penjualan}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/{penjualan}', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{penjualan}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
Route::get('/penjualan/{penjualan}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');


// route detailpenjualan
Route::get('/detailpenjualan', [DetailPenjualanController::class, 'index'])->name('detailpenjualan.index');
Route::get('/detailpenjualan/create', [DetailPenjualanController::class, 'create'])->name('detailpenjualan.create');
Route::post('/detailpenjualan', [DetailPenjualanController::class, 'store'])->name('detailpenjualan.store');
Route::get('/detailpenjualan/{id}/edit', [DetailPenjualanController::class, 'edit'])->name('detailpenjualan.edit');
Route::put('/detailpenjualan/{id}', [DetailPenjualanController::class, 'update'])->name('detailpenjualan.update');
Route::delete('/detailpenjualan/{id}', [DetailPenjualanController::class, 'destroy'])->name('detailpenjualan.destroy');
});

// Dashboard (protected)
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');








