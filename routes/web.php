<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    // Dashboard (Semua Role)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Transaksi & Laporan (Semua Role)
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Master Data (Super Admin & Admin)
    Route::middleware(['role:super_admin,admin'])->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('pemasok', PemasokController::class);
        Route::resource('barang', BarangController::class);
    });

    // Manajemen User (Hanya Super Admin)
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});
