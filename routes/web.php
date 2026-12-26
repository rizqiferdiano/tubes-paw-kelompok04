<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/shop-profile', [ShopProfileController::class, 'edit'])->name('shop-profile.edit');
Route::put('/shop-profile', [ShopProfileController::class, 'update'])->name('shop-profile.update');

// Route Katalog Pelanggan
Route::get('/katalog', [ServiceController::class, 'catalog'])->name('catalog.index');
Route::get('/katalog/{service}', [ServiceController::class, 'show'])->name('catalog.show');

// Route Admin (CRUD Kategori & Layanan)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);
});
