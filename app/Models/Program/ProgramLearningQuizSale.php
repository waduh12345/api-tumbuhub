<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramLearningQuizSale extends Model
{
    protected $table = 'program_learning_quiz_sales';

    protected $fillable = [
        'program_learning_id',
        'sales_id',
        'started_at',
        'score',
        'total_questions',
        'passed',
        'completed_at',
        'answers',
    ];

    protected function casts(): array
    {
        return [
            'passed' => 'boolean',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'answers' => 'array',
        ];
    }

    public function programLearning()
    {
        return $this->belongsTo(ProgramLearning::class, 'program_learning_id');
    }

    public function sales()
    {
        return $this->belongsTo(\App\Models\User::class, 'sales_id');
    }
}
