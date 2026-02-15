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
        'country',
        'country_code',
        'region',
        'city',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
