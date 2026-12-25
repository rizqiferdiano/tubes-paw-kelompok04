<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/shop-profile', [ShopProfileController::class, 'edit'])->name('shop-profile.edit');
Route::put('/shop-profile', [ShopProfileController::class, 'update'])->name('shop-profile.update');
