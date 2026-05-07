<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// Публичный роут (доступен всем)
Route::get('/products', [ProductController::class, 'index']);

// Роут для получения токена (чтобы можно было потестить)
Route::post('/login', [AuthController::class, 'login']);

// Защищенные роуты
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('products', ProductController::class)->except('index');
});