<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('model:prune', [
    '--model' => [Spatie\OneTimePasswords\Models\OneTimePassword::class],
])->daily();
