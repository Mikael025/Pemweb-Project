<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\InventarisController;

// Redirect halaman utama langsung ke index inventaris
Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

Route::resource('kategori', KategoriController::class);
Route::resource('lokasi', LokasiController::class);
Route::resource('inventaris', InventarisController::class)->parameters([
    'inventaris' => 'inventari'
]);
