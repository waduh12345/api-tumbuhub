<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'public',
    'as' => 'public.',
    // 'middleware' => ['auth:api'],
], function () {
    // Programs Routes
    Route::get('/programs', [\App\Http\Controllers\Api\V1\Public\ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/{model}', [\App\Http\Controllers\Api\V1\Public\ProgramController::class, 'show'])->name('programs.show');
});
