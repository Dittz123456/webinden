<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\PostController;

// ============================================
// PUBLIC ROUTES (Aksesibel untuk semua orang)
// ============================================

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// Route debug cek path
Route::get('/cek-path', function () {
    $path = public_path('storage/fotos/01KNR63GD0N2XKB6V11QGBHBG8.jfif');
    return [
        'path' => $path,
        'exists' => file_exists($path),
        'files' => glob(public_path('storage/fotos/*')),
    ];
});

// Route untuk serve file .jfif
Route::get('/storage/fotos/{filename}', function ($filename) {
    $path = public_path('storage/fotos/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, [
        'Content-Type' => 'image/jpeg',
    ]);
});

// Galery Routes
Route::resource('galery', GaleryController::class, [
    'only' => ['index', 'show']
]);

// Foto Routes
Route::resource('foto', FotoController::class, [
    'only' => ['index', 'show']
]);

// Post Routes
Route::get('/post', [PostController::class, 'index'])->name('post.index');
Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');

// ============================================
// ADMIN ROUTES (Memerlukan authentikasi)
// ============================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Galery Admin Routes (Create, Edit, Delete)
    Route::resource('galery', GaleryController::class, [
        'only' => ['create', 'store', 'edit', 'update', 'destroy']
    ]);

    // Foto Admin Routes (Create, Edit, Delete)
    Route::resource('foto', FotoController::class, [
        'only' => ['create', 'store', 'edit', 'update', 'destroy']
    ]);

    // Post Admin Routes (Create, Edit, Delete)
    Route::resource('post', PostController::class, [
        'only' => ['create', 'store', 'edit', 'update', 'destroy']
    ]);

});

// ============================================
// FALLBACK ROUTE (404 Page)
// ============================================

Route::fallback(function () {
    return view('errors.404');
});