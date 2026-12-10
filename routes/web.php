<?php

use App\Http\Controllers\Panel\ThemeController;
use App\Http\Controllers\Security\CspReportController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/web/auth.php';
require __DIR__ . '/web/user.php';
require __DIR__ . '/web/admin.php';
require __DIR__ . '/web/superadmin.php';

Route::post('/csp-report', [CspReportController::class, 'store'])
    ->middleware('throttle:60,1')
    ->name('csp.report');

Route::middleware(['auth', 'throttle:30,1'])
    ->patch('/panel/theme', [ThemeController::class, 'update'])
    ->name('panel.theme.update');
