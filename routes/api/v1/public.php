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

    // Programs Routes
    Route::get('/programs', [\App\Http\Controllers\Api\V1\Public\ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/{model}', [\App\Http\Controllers\Api\V1\Public\ProgramController::class, 'show'])->name('programs.show');

    // Program Sales Routes
    Route::get('/programs/{program}/sales', [\App\Http\Controllers\Api\V1\Public\ProgramSalesController::class, 'index'])->name('programs.sales.index');
});
