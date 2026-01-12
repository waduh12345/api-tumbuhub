<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ProgramRegistration extends Model
{
    use LogsActivity;

    protected $fillable = [
        'program_id',
        'sales_id',
        'name',
        'email',
        'phone',
        'parameter_value',
        'status',
    ];

    protected $casts = [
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

    public function sales()
    {
        return $this->belongsTo(\App\Models\User::class, 'sales_id');
    }

    // public function referral()
    // {
    //     return $this->morphOne(\App\Models\User\UserReferral::class, 'context');
    // }
}
