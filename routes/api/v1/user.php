<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'user',
    'as' => 'user.',
    'middleware' => ['auth:api'],
], function () {
    // Export Import User Routes
    Route::post('/users/export', [App\Http\Controllers\Api\V1\User\Excel\UserExportImportController::class, 'export'])->name('users.export');
    Route::post('/users/import', [App\Http\Controllers\Api\V1\User\Excel\UserExportImportController::class, 'import'])->name('users.import');

    // Users Routes
    Route::get('/users', [App\Http\Controllers\Api\V1\User\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{model}', [App\Http\Controllers\Api\V1\User\UserController::class, 'show'])->name('users.show');
    Route::post('/users', [App\Http\Controllers\Api\V1\User\UserController::class, 'store'])->name('users.store');
    Route::put('/users/{model}', [App\Http\Controllers\Api\V1\User\UserController::class, 'update'])->name('users.update');
    Route::put('/users/{model}/password', [App\Http\Controllers\Api\V1\User\UserController::class, 'changePassword'])->name('users.change-password');
    Route::put('/users/{model}/email', [App\Http\Controllers\Api\V1\User\UserController::class, 'validateEmail'])->name('users.validate-email');
    Route::post('/users/status', [App\Http\Controllers\Api\V1\User\UserController::class, 'updateStatus'])->name('users.update-status');
    Route::delete('/users/{model}', [App\Http\Controllers\Api\V1\User\UserController::class, 'destroy'])->name('users.destroy');
});
