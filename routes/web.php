<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GalleryController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/brand', 'pages.brand')->name('brand');
Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::view('/location', 'pages.location')->name('location');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
