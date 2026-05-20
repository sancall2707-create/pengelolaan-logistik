<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LaporanController;

// Landing page (public)
Route::get('/', fn() => view('landing'))->name('home');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('karyawan', KaryawanController::class)->except(['show']);
        Route::resource('barang', BarangController::class)->except(['show']);

        Route::prefix('stok-masuk')->name('stok-masuk.')->group(function () {
            Route::get('/', [StokMasukController::class, 'index'])->name('index');
            Route::get('/create', [StokMasukController::class, 'create'])->name('create');
            Route::post('/', [StokMasukController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [StokMasukController::class, 'edit'])->name('edit');
            Route::put('/{id}', [StokMasukController::class, 'update'])->name('update');
            Route::delete('/{id}', [StokMasukController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('stok-keluar')->name('stok-keluar.')->group(function () {
            Route::get('/', [StokKeluarController::class, 'index'])->name('index');
            Route::get('/create', [StokKeluarController::class, 'create'])->name('create');
            Route::post('/', [StokKeluarController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [StokKeluarController::class, 'edit'])->name('edit');
            Route::put('/{id}', [StokKeluarController::class, 'update'])->name('update');
            Route::delete('/{id}', [StokKeluarController::class, 'destroy'])->name('destroy');
        });

        Route::post('invoice/{id}/terbitkan', [InvoiceController::class, 'terbitkan'])->name('invoice.terbitkan');
        Route::get('invoice/{id}/edit', [InvoiceController::class, 'edit'])->name('invoice.edit');
        Route::put('invoice/{id}', [InvoiceController::class, 'update'])->name('invoice.update');
    });

    // Manager only
    Route::middleware(['role:manager'])->group(function () {
        Route::post('invoice/{id}/setujui', [InvoiceController::class, 'setujui'])->name('invoice.setujui');
        Route::post('invoice/{id}/tolak', [InvoiceController::class, 'tolak'])->name('invoice.tolak');
    });

    // Both Admin & Manager
    Route::prefix('invoice')->name('invoice.')->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('/{id}', [InvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/pdf', [InvoiceController::class, 'downloadPdf'])->name('pdf');
    });

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/stok-masuk', [LaporanController::class, 'stokMasuk'])->name('stok-masuk');
        Route::get('/stok-keluar', [LaporanController::class, 'stokKeluar'])->name('stok-keluar');
        Route::get('/rekap-bulanan', [LaporanController::class, 'rekapBulanan'])->name('rekap');
        Route::get('/stok-masuk/pdf', [LaporanController::class, 'stokMasukPdf'])->name('stok-masuk-pdf');
        Route::get('/stok-keluar/pdf', [LaporanController::class, 'stokKeluarPdf'])->name('stok-keluar-pdf');
        Route::get('/rekap-bulanan/pdf', [LaporanController::class, 'rekapPdf'])->name('rekap-pdf');
    });
});
