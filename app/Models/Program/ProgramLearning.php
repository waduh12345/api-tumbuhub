<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramLearning extends Model
{
    protected $fillable = [
        'program_id',
        'program_learning_category_id',
        'nomor',
        'title',
        'description',
        'file_pdf',
        'link_youtube',
        'file_video',
        'status',
        'quiz_time_limit_minutes',
        'quiz_minimum_score_percent',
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

    public function programLearningCategory()
    {
        return $this->belongsTo(ProgramLearningCategory::class, 'program_learning_category_id');
    }

    public function programLearningQuizzes()
    {
        return $this->hasMany(ProgramLearningQuiz::class, 'program_learning_id');
    }

    public function programLearningSales()
    {
        return $this->hasMany(ProgramLearningSale::class, 'program_learning_id');
    }

    public function programLearningQuizSales()
    {
        return $this->hasMany(ProgramLearningQuizSale::class, 'program_learning_id');
    }
}
