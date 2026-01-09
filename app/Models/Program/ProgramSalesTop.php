<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramSalesTop extends Model
{
    protected $fillable = [
        'user_id',
        'order',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
