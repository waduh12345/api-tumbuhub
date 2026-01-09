<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramTop extends Model
{
    protected $fillable = [
        'program_id',
        'order',
        'status',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
