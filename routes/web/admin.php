<?php

use App\Http\Middleware\Security\SanitizeAdminInput;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'panel.auth', SanitizeAdminInput::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/', 'admin.index')->name('dashboard');
    });
