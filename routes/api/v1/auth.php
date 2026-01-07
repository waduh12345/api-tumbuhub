<?php

use Illuminate\Support\Facades\Route;

// Login
Route::post('/login', [App\Http\Controllers\Api\V1\Auth\AuthenticatedController::class, 'login'])->name('login');

// Register
Route::post('/register', [App\Http\Controllers\Api\V1\Auth\RegisterController::class, 'store'])->name('register');

// Reset Password
Route::post('/password/reset', [App\Http\Controllers\Api\V1\Auth\PasswordResetController::class, 'store'])->name('password.reset');
Route::put('/password/reset', [App\Http\Controllers\Api\V1\Auth\PasswordResetController::class, 'validateOtp'])->name('password.validate-otp');
Route::post('/password/resend-otp', [App\Http\Controllers\Api\V1\Auth\PasswordResetController::class, 'resendOtp'])->name('password.resend-otp');

// Must be authenticated
Route::middleware('auth:api')->group(function () {
    // Me
    Route::get('/me', [App\Http\Controllers\Api\V1\Auth\AuthenticatedController::class, 'me'])->name('me');

    // Validate Register Email
    Route::put('/register', [App\Http\Controllers\Api\V1\Auth\RegisterController::class, 'validateEmail'])->name('register.validate-email');
    Route::post('/register/resend-otp', [App\Http\Controllers\Api\V1\Auth\RegisterController::class, 'resendOtp'])->name('register.resend-otp');

    // Update profile
    Route::put('/me', [App\Http\Controllers\Api\V1\Auth\AuthenticatedController::class, 'update'])->name('me.update');

    // Logout
    Route::post('/logout', [App\Http\Controllers\Api\V1\Auth\AuthenticatedController::class, 'logout'])->name('logout');
});
