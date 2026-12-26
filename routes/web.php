<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ShopProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/shop-profile', [ShopProfileController::class, 'edit'])->name('shop-profile.edit');
Route::put('/shop-profile', [ShopProfileController::class, 'update'])->name('shop-profile.update');

Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
