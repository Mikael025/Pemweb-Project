<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
=======
use app\Http\Controllers\InventarisController;
use app\Http\Controllers\KategoriController;
use app\Http\Controllers\LokasiController;
>>>>>>> tabel

Route::get('/', function () {
    return view('welcome');
});
<<<<<<< HEAD
=======

Route::resource('kategori', KategoriController::class);
Route::resource('lokasi', LokasiController::class);
Route::resource('inventaris', InventarisController::class)->parameters([
    'inventaris' => 'inventari'
]);
>>>>>>> tabel
