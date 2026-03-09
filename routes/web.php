<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/view', [\App\Http\Controllers\UrlController::class, 'redirectView']);
Route::get('/{encoded}', [\App\Http\Controllers\UrlController::class, 'redirect'])->name('redirect');
