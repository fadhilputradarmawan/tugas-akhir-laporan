<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AtasanController;
use App\Http\Controllers\StokController;

Route::get('/', [PermintaanController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Auth::routes(); // requires laravel/ui

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');;


Route::get('/home', function () {
    return redirect('/');
});

Route::middleware('auth')->group(function () {
    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
    Route::get('/history', [PermintaanController::class, 'history'])->name('permintaan.history');
    Route::get('/monitoring/download', [PermintaanController::class, 'downloadMonitoring'])->name('monitoring.download');

    Route::middleware('role:atasan')->group(function () {
        Route::get('/approval', [AtasanController::class, 'approvalIndex'])->name('approval.index');
        Route::post('/approval/{id}', [AtasanController::class, 'approval'])->name('approval.update');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/verifikasi', [AdminController::class, 'verifikasiIndex'])->name('verifikasi.index');
        Route::post('/verifikasi/{id}', [AdminController::class, 'verifikasi'])->name('verifikasi.update');
        Route::get('/admin/laporan/download', [AdminController::class, 'downloadReport'])->name('admin.report.download');
        Route::get('/admin/master-data', [AdminController::class, 'masterDataIndex'])->name('admin.master-data');
        Route::post('/admin/settings/unit-monthly-quota', [AdminController::class, 'updateUnitMonthlyQuota'])->name('admin.settings.unit-monthly-quota.update');
        Route::post('/admin/master-data/barang', [AdminController::class, 'storeBarangMaster'])->name('admin.master-data.barang.store');
        Route::post('/admin/master-data/kategori', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');
        Route::put('/admin/master-data/kategori/{id}', [AdminController::class, 'updateKategori'])->name('admin.kategori.update');
        Route::delete('/admin/master-data/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.kategori.destroy');
        Route::post('/admin/barang', [StokController::class, 'storeBarang'])->name('admin.barang.store');
        Route::post('/admin/stok/masuk/{barang}', [StokController::class, 'stokMasuk'])->name('admin.stok.masuk');
        Route::post('/admin/stok/keluar/{barang}', [StokController::class, 'stokKeluar'])->name('admin.stok.keluar');
    });
});


