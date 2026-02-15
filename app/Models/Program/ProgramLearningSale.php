<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;

class ProgramLearningSale extends Model
{
    protected $table = 'program_learning_sales';

    protected $fillable = [
        'program_learning_id',
        'sales_id',
        'started_at',
        'completed_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'status' => 'boolean',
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
