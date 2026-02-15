<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramLearningCategory extends Model
{
    protected $fillable = [
        'program_id',
        'title',
        'description',
        'nomor',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function programLearnings()
    {
        return $this->hasMany(ProgramLearning::class, 'program_learning_category_id');
    }
}
