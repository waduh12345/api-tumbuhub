<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramShare extends Model
{
    protected $fillable = [
        'program_id',
        'shared_by',
        'shared_to',
        'share_count',
        'ip',
        'user_agent',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function sharedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'shared_by');
    }
}
