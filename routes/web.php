<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\HomeController;

// Route untuk Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route untuk Kategori
Route::resource('kategori', KategoriController::class);

// Route untuk Harga
Route::resource('harga', HargaController::class);
