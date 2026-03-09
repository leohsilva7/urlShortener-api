<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (){
   Route::post('/short', [\App\Http\Controllers\UrlController::class, 'generateShortUrl']);
   Route::get('/{encoded}', [\App\Http\Controllers\UrlController::class, 'redirect']);
});
