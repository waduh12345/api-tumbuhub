<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'package', 'as' => 'package.'], function () {
    Route::post('/checkout', [\App\Http\Controllers\Api\V1\Package\PackageCheckoutController::class, '__invoke'])->name('checkout');

    Route::get('/packages', [\App\Http\Controllers\Api\V1\Package\PackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/{model}', [\App\Http\Controllers\Api\V1\Package\PackageController::class, 'show'])->name('packages.show');
    Route::get('/features', [\App\Http\Controllers\Api\V1\Package\PackageFeatureController::class, 'index'])->name('features.index');
    Route::get('/features/{model}', [\App\Http\Controllers\Api\V1\Package\PackageFeatureController::class, 'show'])->name('features.show');
});

Route::group([
    'prefix' => 'package',
    'as' => 'package.',
    'middleware' => ['auth:api'],
], function () {
    Route::post('/packages', [\App\Http\Controllers\Api\V1\Package\PackageController::class, 'store'])->name('packages.store');
    Route::put('/packages/{model}', [\App\Http\Controllers\Api\V1\Package\PackageController::class, 'update'])->name('packages.update');
    Route::delete('/packages/{model}', [\App\Http\Controllers\Api\V1\Package\PackageController::class, 'destroy'])->name('packages.destroy');

    Route::post('/features', [\App\Http\Controllers\Api\V1\Package\PackageFeatureController::class, 'store'])->name('features.store');
    Route::put('/features/{model}', [\App\Http\Controllers\Api\V1\Package\PackageFeatureController::class, 'update'])->name('features.update');
    Route::delete('/features/{model}', [\App\Http\Controllers\Api\V1\Package\PackageFeatureController::class, 'destroy'])->name('features.destroy');

    Route::get('/registrations', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{model}/usage-summary', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationLogController::class, 'usageSummary'])->name('registrations.usage-summary');
    Route::get('/registrations/{model}', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationController::class, 'show'])->name('registrations.show');
    Route::post('/registrations', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationController::class, 'store'])->name('registrations.store');
    Route::put('/registrations/{model}', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('/registrations/{model}', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationController::class, 'destroy'])->name('registrations.destroy');

    Route::get('/payments', [\App\Http\Controllers\Api\V1\Package\PackagePaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{model}', [\App\Http\Controllers\Api\V1\Package\PackagePaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments', [\App\Http\Controllers\Api\V1\Package\PackagePaymentController::class, 'store'])->name('payments.store');
    Route::put('/payments/{model}', [\App\Http\Controllers\Api\V1\Package\PackagePaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{model}', [\App\Http\Controllers\Api\V1\Package\PackagePaymentController::class, 'destroy'])->name('payments.destroy');
    Route::post('/payments/{model}/approve', [\App\Http\Controllers\Api\V1\Package\PackagePaymentController::class, 'approve'])->name('payments.approve');

    Route::get('/registration-logs', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationLogController::class, 'index'])->name('registration-logs.index');
    Route::get('/registration-logs/{model}', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationLogController::class, 'show'])->name('registration-logs.show');
    Route::post('/registration-logs', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationLogController::class, 'store'])->name('registration-logs.store');
    Route::put('/registration-logs/{model}', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationLogController::class, 'update'])->name('registration-logs.update');
    Route::delete('/registration-logs/{model}', [\App\Http\Controllers\Api\V1\Package\PackageRegistrationLogController::class, 'destroy'])->name('registration-logs.destroy');
});
