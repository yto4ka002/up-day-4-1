<?php

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'account', ['register' => false])->name('login');
    Route::view('/register', 'account', ['register' => true]);
    Route::post('/register', [AccountController::class, 'register']);
    Route::post('/', [AccountController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [AccountController::class, 'logout'])->middleware('auth');
