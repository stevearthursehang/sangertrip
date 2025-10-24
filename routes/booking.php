<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

// Booking Routes
Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/step1', [BookingController::class, 'step1'])->name('step1');
    Route::post('/step1', [BookingController::class, 'processStep1'])->name('process.step1');

    Route::get('/step2', [BookingController::class, 'step2'])->name('step2');
    Route::post('/step2', [BookingController::class, 'processStep2'])->name('process.step2');

    Route::get('/step3', [BookingController::class, 'step3'])->name('step3');
    Route::post('/step3', [BookingController::class, 'processStep3'])->name('process.step3');

    Route::get('/step4', [BookingController::class, 'step4'])->name('step4');
    Route::post('/payment', [BookingController::class, 'processPayment'])->name('process.payment');

    Route::get('/confirmation/{bookingReference}', [BookingController::class, 'confirmation'])->name('confirmation');
});
