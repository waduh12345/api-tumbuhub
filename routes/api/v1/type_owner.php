<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'type-owner',
    'as' => 'type_owner.',
    'middleware' => ['auth:api'],
], function () {
    // Type Owner Routes
    Route::get('/type-owners', [\App\Http\Controllers\Api\V1\TypeOwner\TypeOwnerController::class, 'index'])->name('type-owners.index');
    Route::get('/type-owners/{typeOwner}', [\App\Http\Controllers\Api\V1\TypeOwner\TypeOwnerController::class, 'show'])->name('type-owners.show');
    Route::post('/type-owners', [\App\Http\Controllers\Api\V1\TypeOwner\TypeOwnerController::class, 'store'])->name('type-owners.store');
    Route::put('/type-owners/{typeOwner}', [\App\Http\Controllers\Api\V1\TypeOwner\TypeOwnerController::class, 'update'])->name('type-owners.update');
    Route::delete('/type-owners/{typeOwner}', [\App\Http\Controllers\Api\V1\TypeOwner\TypeOwnerController::class, 'destroy'])->name('type-owners.destroy');
});
