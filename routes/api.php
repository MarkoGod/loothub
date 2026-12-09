<?php

use App\Http\Controllers\Api\ListingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public, read-only marketplace API for third-party integrations.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/listings', [ListingController::class, 'index'])->name('api.listings.index');
    Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('api.listings.show');
});
