<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public booking routes
Route::prefix('bookings')->group(function () {
    Route::post('/', [BookingController::class, 'store']);
    Route::get('/{bookingReference}', [BookingController::class, 'show']);
    Route::post('/{bookingReference}/cancel', [BookingController::class, 'cancel']);
    Route::post('/check-availability', [BookingController::class, 'checkAvailability']);
    Route::get('/guides/available', [BookingController::class, 'getAvailableGuides']);
});

// Payment routes
Route::prefix('payments')->group(function () {
    Route::post('/{bookingReference}', [PaymentController::class, 'createPayment']);
    Route::post('/notification', [PaymentController::class, 'notification']);
    Route::get('/{bookingReference}/status', [PaymentController::class, 'status']);
});