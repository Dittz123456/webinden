<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\PostController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// Resource routes untuk Galery
Route::resource('galery', GaleryController::class);

// Resource routes untuk Foto
Route::resource('foto', FotoController::class);

// Route untuk Post
Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');
