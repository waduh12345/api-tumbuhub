<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramView extends Model
{
    protected $fillable = [
        'program_id',
        'views',
        'ip',
        'user_agent',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
