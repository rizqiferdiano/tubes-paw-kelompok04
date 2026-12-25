use App\Http\Controllers\ReviewController;

Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');

Route::middleware('auth')->group(function () {
    Route::get('/bookings/{booking}/ulasan', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/bookings/{booking}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
