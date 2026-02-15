<?php

namespace App\Http\Controllers;

use App\Traits\WithReturnResponse;
use Illuminate\Auth\Access\AuthorizationException;

abstract class Controller
{
    use WithReturnResponse;

    protected function authorize(string $ability, mixed $arguments = null): void
    {
        $user = auth()->user();

        if (! $user) {
            throw new AuthorizationException('This action is unauthorized.', 403);
        }

        if (request()->is('api/*')) {
            if (! $user->hasPermissionTo($ability, 'api')) {
                throw new AuthorizationException('This action is unauthorized.', 403);
            }

            return;
        }

        if (! $user->can($ability, $arguments)) {
            throw new AuthorizationException('This action is unauthorized.', 403);
        }
    }
}
