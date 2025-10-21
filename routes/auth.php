<?php

/*
|--------------------------------------------------------------------------
| DEPRECATED - Authentication Routes (Laravel Breeze)
|--------------------------------------------------------------------------
|
| These routes are now deprecated. Authentication is now handled separately:
| - Admin authentication: routes/admin.php (AdminAuthController)
| - Front office authentication: routes/front.php (AuthController)
|
| This file is kept for backward compatibility but is no longer actively used.
| You can safely delete this file if you don't need password reset functionality.
|
*/

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

// Password Reset functionality (can be used by both admin and front office)
Route::middleware('guest')->group(function () {
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

