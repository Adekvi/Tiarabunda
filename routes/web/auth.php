<?php

use App\Http\Controllers\Auth\Forgot\ForgotController;
use App\Http\Controllers\Auth\Login\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/forgot-password', [ForgotController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [ForgotController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:10,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [ForgotController::class, 'showResetForm'])
        ->where('token', '[A-Za-z0-9]+')
        ->name('password.reset');
    Route::post('/reset-password', [ForgotController::class, 'reset'])
        ->middleware('throttle:10,1')
        ->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('logout');
