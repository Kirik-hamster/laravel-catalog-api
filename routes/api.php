<?php
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);

// Пока без аутентификации, чтобы ты мог проверить в браузере. 
// Когда проверишь — обернешь в middleware('auth:sanctum')
Route::apiResource('products', ProductController::class)->except('index');