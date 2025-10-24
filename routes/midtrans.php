<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransWebhookController;

// Midtrans Webhook Routes
Route::post('/notification', [MidtransWebhookController::class, 'handleNotification']);
Route::get('/finish', [MidtransWebhookController::class, 'paymentFinish']);
Route::get('/unfinish', [MidtransWebhookController::class, 'paymentUnfinish']);
Route::get('/error', [MidtransWebhookController::class, 'paymentError']);
