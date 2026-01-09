<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'like',
    'as' => 'like.',
    'middleware' => ['auth:api'],
], function () {
    Route::get('/', [App\Http\Controllers\Api\V1\Like\LikeController::class, 'index'])->name('index');
    Route::put('/', [App\Http\Controllers\Api\V1\Like\LikeController::class, 'toggle'])->name('toggle');
});
