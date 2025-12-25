<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'notification',
    'as' => 'notification.',
    'middleware' => ['auth:api'],
], function () {
    Route::get('/', [App\Http\Controllers\Api\V1\NotificationController::class, 'index'])->name('index');
    Route::put('/read/{id}', [App\Http\Controllers\Api\V1\NotificationController::class, 'readNotification'])->name('read');
    Route::put('/read-all', [App\Http\Controllers\Api\V1\NotificationController::class, 'readAllNotification'])->name('read.all');
});
