<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('listings', [ListingController::class, 'index'])->name('listings.index');
    Route::get('listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('listings/{listing}', [ListingController::class, 'show'])->whereNumber('listing')->name('listings.show');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('listings/{listing}/buy', [OrderController::class, 'store'])->name('orders.store');
    Route::patch('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::post('orders/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

require __DIR__.'/settings.php';
