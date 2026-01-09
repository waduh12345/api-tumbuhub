<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'invite',
    'as' => 'invite.',
    // 'middleware' => ['auth:api'],
], function () {
    // Post an invite
    Route::post('/{program}', [\App\Http\Controllers\Api\V1\Invite\InviteController::class, 'invite'])->name('send');
    Route::get('/{program}/{email}', [\App\Http\Controllers\Api\V1\Invite\InviteController::class, 'acceptInvite'])->name('accept');
});
