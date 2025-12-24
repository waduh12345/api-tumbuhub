<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ProgramSales extends Model
{
    use LogsActivity;

    protected $fillable = [
        'program_id',
        'email',
        'is_corporate',
        'status',
    ];

    protected $casts = [
        'is_corporate' => 'boolean',
        'status' => 'boolean',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }
}
