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

Route::middleware('auth')->controller(\App\Http\Controllers\EnrollmentController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/apply', 'apply');
    Route::post('/apply', 'store');
    Route::post('/status/{item}', 'status');
    Route::post('/review/{item}', 'review');
});
