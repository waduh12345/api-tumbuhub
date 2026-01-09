<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;

class UserLike extends Model
{
    protected $fillable = [
        'user_id',
        'likeable_type',
        'likeable_id',
    ];

    public function likeable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
