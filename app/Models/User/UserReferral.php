<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;

class UserReferral extends Model
{
    protected $fillable = [
        'referrer_id',
        'referrable_id',
        'context_type',
        'context_id',
    ];

    public function referrer()
    {
        return $this->belongsTo(\App\Models\User::class, 'referrer_id');
    }

    public function referrable()
    {
        return $this->belongsTo(\App\Models\User::class, 'referrable_id');
    }

    public function context()
    {
        return $this->morphTo();
    }
}
