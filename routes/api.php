<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookReceiverController;
use App\Http\Controllers\MidtransCallbackController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Webhook endpoints
Route::post('/webhooks/fingerspot', [WebhookReceiverController::class, 'handleFingerspot']);
Route::post('/webhooks/midtrans', [MidtransCallbackController::class, 'handleNotification']);
