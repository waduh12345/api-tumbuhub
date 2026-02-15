<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth:api'],
], function () {
    // Total Statistics (filtered by user login)
    Route::get('/total-owners', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalOwners'])->name('total-owners'); // Super Admin only
    Route::get('/total-programs', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalPrograms'])->name('total-programs');
    Route::get('/total-program-registrations', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalProgramRegister'])->name('total-program-registrations');
    Route::get('/total-program-views', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalProgramViews'])->name('total-program-views');
    Route::get('/total-program-shares', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalProgramShares'])->name('total-program-shares');
    Route::get('/total-sales', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'totalSales'])->name('total-sales');
    Route::get('/top-5-program', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'top5Program'])->name('top-5-program');
    Route::get('/top-sales', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'topSales'])->name('top-sales');
    Route::get('/monthly-user-growth', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'monthlyUserGrowth'])->name('monthly-user-growth');

    // Detail List for Dashboard Tables
    Route::get('/list-program-views', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'listProgramViews'])->name('list-program-views');
    Route::get('/list-program-shares', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'listProgramShares'])->name('list-program-shares');
    Route::get('/list-program-registrations', [\App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'listProgramRegistrations'])->name('list-program-registrations');
});
