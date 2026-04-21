<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TopUpController;

// Endpoint Webhook untuk Midtrans
Route::post('/midtrans/webhook', [TopUpController::class, 'webhook']);
Route::post('/rfid/pay', [TopUpController::class, 'payWithRfid']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
