<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login',  [AuthController::class, 'index']);
    Route::post('/login',  [AuthController::class, 'login'])->name('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [QuoteController::class, 'index']);
});

Route::get('/getquotes/{numberOfQuotes?}', [QuoteController::class, 'getquotes']);