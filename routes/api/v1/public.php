<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'public',
    'as' => 'public.',
    // 'middleware' => ['auth:api'],
], function () {
    // Register for Programs
    Route::post('/programs/register', [\App\Http\Controllers\Api\V1\Public\ProgramRegisterController::class, 'store'])->name('program.store');
    Route::post('/programs/sales', [\App\Http\Controllers\Api\V1\Public\ProgramRegisterController::class, 'storeAffiliate'])->name('program.sales.store');

    // Program Categories Routes
    Route::get('/program-categories', [\App\Http\Controllers\Api\V1\Public\ProgramCategoryController::class, 'index'])->name('program-categories.index');
    Route::get('/program-categories/{model}', [\App\Http\Controllers\Api\V1\Public\ProgramCategoryController::class, 'show'])->name('program-categories.show');

    // Programs Routes
    Route::get('/programs', [\App\Http\Controllers\Api\V1\Public\ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/{model}', [\App\Http\Controllers\Api\V1\Public\ProgramController::class, 'show'])->name('programs.show');

    // Program Sales Routes
    Route::get('/programs/{program}/sales', [\App\Http\Controllers\Api\V1\Public\ProgramSalesController::class, 'index'])->name('programs.sales.index');

    // Top Programs Routes
    Route::get('/top-programs', [\App\Http\Controllers\Api\V1\Public\ProgramTopController::class, 'index'])->name('top-programs.index');
    Route::get('/top-programs/{model}', [\App\Http\Controllers\Api\V1\Public\ProgramTopController::class, 'show'])->name('top-programs.show');

    // Top Program Sales Routes
    Route::get('/top-sales', [\App\Http\Controllers\Api\V1\Public\ProgramSalesTopController::class, 'index'])->name('top-sales.index');
    Route::get('/top-sales/{model}', [\App\Http\Controllers\Api\V1\Public\ProgramSalesTopController::class, 'show'])->name('top-sales.show');
});
