<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SuratBebasLabController;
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

    // Surat Bebas Lab (BL-11)
    Route::get('/surat-bebas-lab/cetak/{suratBebasLab}', [SuratBebasLabController::class, 'cetak'])
        ->name('surat-bebas-lab.cetak');
    Route::resource('surat-bebas-lab', SuratBebasLabController::class)->parameters([
        'surat-bebas-lab' => 'suratBebasLab',
    ])->except(['show', 'edit', 'update']);
});
