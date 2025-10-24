<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReservationPdfController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinations', [HomeController::class, 'destinations'])->name('destinations');
Route::get('/promotions', [HomeController::class, 'promotions'])->name('promotions');
Route::get('/umkm', [HomeController::class, 'umkm'])->name('umkm');

// Reservation PDF route
Route::get('/reservation-pdf/{reservation}', [ReservationPdfController::class, 'generate'])
    ->name('reservation.pdf');

require __DIR__.'/midtrans.php';
require __DIR__.'/booking.php';
