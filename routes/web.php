<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// HALAMAN UTAMA / KASIR
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/sale/store', [DashboardController::class, 'storeSale'])->name('sale.store');

// FITUR STOK BARANG
Route::get('/stok', [DashboardController::class, 'stok'])->name('stok');
Route::post('/product/store', [DashboardController::class, 'storeProduct'])->name('product.store');
Route::put('/product/update/{id}', [DashboardController::class, 'updateProduct'])->name('product.update');
Route::delete('/product/destroy/{id}', [DashboardController::class, 'destroyProduct'])->name('product.destroy');

// FITUR MEMBER
Route::get('/member', [DashboardController::class, 'member'])->name('member');
Route::post('/member/store', [DashboardController::class, 'storeMember'])->name('member.store');

// FITUR LAPORAN
Route::get('/laporan', [DashboardController::class, 'laporan'])->name('laporan');
Route::get('/laporan/cetak', [DashboardController::class, 'cetakLaporanHariIni'])->name('laporan.cetak');