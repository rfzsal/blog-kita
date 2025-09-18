<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;

Route::get('/', [BlogController::class, 'index'])->name('home');

Route::get('/artikel', [BlogController::class, 'index'])->name('home.filter');

Route::get('/artikel/{slug}', [BlogController::class, 'show'])->name('blog');

Route::get('/kunjungan', [BlogController::class, 'kunjungan'])->name('kunjungan');

Route::get('/app', function () {
    return redirect()->route('app.artikel');
})->middleware(['auth', 'verified'])->name('app');

Route::get('/app/artikel', [PostController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('app.artikel');

Route::get('/app/artikel/buat', [PostController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('app.artikel.create');

Route::get('/app/artikel/ubah/{slug}', [PostController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('app.artikel.edit');

Route::post('/app/artikel/buat', [PostController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('app.artikel.store');

Route::post('/app/artikel/ubah/{id}', [PostController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('app.artikel.update');

Route::post('/app/artikel/hapus', [PostController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('app.artikel.destroy');

Route::get('/app/kategori', [CategoryController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('app.kategori');

Route::post('/app/kategori/hapus', [CategoryController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('app.kategori.destroy');

Route::post('/app/kategori/ubah/{id}', [CategoryController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('app.kategori.update');

Route::get('/app/tag', [TagController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('app.tag');

Route::post('/app/tag/ubah/{id}', [TagController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('app.tag.update');

Route::post('/app/tag/hapus', [TagController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('app.tag.destroy');

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
