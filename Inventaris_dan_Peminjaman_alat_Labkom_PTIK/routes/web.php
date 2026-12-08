<?php

use Illuminate\Support\Facades\Route;
use app\Http\Controllers\InventarisController;
use app\Http\Controllers\KategoriController;
use app\Http\Controllers\LokasiController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('kategori', KategoriController::class);
Route::resource('lokasi', LokasiController::class);
Route::resource('inventaris', InventarisController::class)->parameters([
    'inventaris' => 'inventari'
]);
