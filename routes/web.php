<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ShopProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Route Autentikasi (Login, Register, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route Katalog Pelanggan (Publik)
Route::get('/katalog', [ServiceController::class, 'catalog'])->name('catalog.index');
Route::get('/katalog/{service}', [ServiceController::class, 'show'])->name('catalog.show');

// Route Ulasan & Rating (Publik lihat, Auth beri/hapus)
Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
Route::middleware('auth')->group(function () {
    Route::get('/bookings/{booking}/ulasan', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/bookings/{booking}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Route Booking & WhatsApp (Wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
});

// Route Admin & Profil UMKM (Wajib login & sementara dikunci auth dulu)
Route::middleware('auth')->group(function () {
    Route::get('/shop-profile', [ShopProfileController::class, 'edit'])->name('shop-profile.edit');
    Route::put('/shop-profile', [ShopProfileController::class, 'update'])->name('shop-profile.update');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['show']);
    });
});

Route::view('/profil-usaha', 'shop_profile.show')->name('shop-profile.show');
