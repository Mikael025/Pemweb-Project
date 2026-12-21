<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama langsung ke index inventaris
Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route('inventaris.index'))->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('lokasi', LokasiController::class)->except(['show']);
    Route::resource('inventaris', InventarisController::class)->parameters([
        'inventaris' => 'inventari',
    ]);
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store']);
    Route::get('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'formKembalikan'])
        ->name('peminjaman.form-kembalikan');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'prosesKembalikan'])
        ->name('peminjaman.kembalikan');
});
