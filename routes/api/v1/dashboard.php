<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth:api'],
], function () {
    Route::get('/total-owners', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalOwners'])->name('total-owners');
    Route::get('/total-programs', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalPrograms'])->name('total-programs');
    Route::get('/total-program-registrations', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalProgramRegister'])->name('total-program-registrations');

    // Program Viewed
    Route::get('/total-program-views', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalProgramViews'])->name('total-program-views');
    Route::get('/top-5-program', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'top5Program'])->name('top-5-program');
    Route::get('/top-sales', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'topSales'])->name('top-sales');
    Route::get('/monthly-user-growth', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'monthlyUserGrowth'])->name('monthly-user-growth');
});
