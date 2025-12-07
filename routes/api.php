<?php

use App\Http\Controllers\Api\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Маршруты для работы с платежами
Route::post('/payments/process', [PaymentController::class, 'pay']);
Route::get('/', function (Request $request) {
    return 'ok';
});
