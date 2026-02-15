<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramLearningQuiz extends Model
{
    protected $fillable = [
        'program_learning_id',
        'nomor',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function programLearning()
    {
        return $this->belongsTo(ProgramLearning::class, 'program_learning_id');
    }
}
