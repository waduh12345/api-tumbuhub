<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1', 'as' => 'api.v1.'], function () {
    // Welcome Route
    Route::get('/', function () {
        return response()->json([
            'message' => 'V1 API',
        ]);
    })->name('welcome');

    // Authentication Routes
    require 'v1/auth.php';

    // Role Routes
    require 'v1/role.php';

    // Settings Routes
    require 'v1/setting.php';

    // User Routes
    require 'v1/user.php';

    // Program Routes
    require 'v1/program.php';

    // Public Routes
    require 'v1/public.php';

    // Notification Routes
    require 'v1/notification.php';

    // Dashboard Routes
    require 'v1/dashboard.php';

    // Like Routes
    require 'v1/like.php';

    // Invite Routes
    require 'v1/invite.php';

    // Type Owner Routes
    require 'v1/type_owner.php';

    // Package Routes
    require 'v1/package.php';
});
