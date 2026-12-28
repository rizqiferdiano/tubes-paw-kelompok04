<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ShopProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;

Route::get('/', function () {
    return view('welcome');
});

// Route Ulasan & Rating (Panji)
Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
Route::middleware('auth')->group(function () {
    Route::get('/bookings/{booking}/ulasan', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/bookings/{booking}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Route Profil UMKM (Rizqi)
Route::get('/shop-profile', [ShopProfileController::class, 'edit'])->name('shop-profile.edit');
Route::put('/shop-profile', [ShopProfileController::class, 'update'])->name('shop-profile.update');

// Route Katalog Pelanggan (Ilham)
Route::get('/katalog', [ServiceController::class, 'catalog'])->name('catalog.index');
Route::get('/katalog/{service}', [ServiceController::class, 'show'])->name('catalog.show');

// Route Admin (CRUD Kategori & Layanan)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);
});

// Route Booking & WhatsApp (Jonathan)
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
