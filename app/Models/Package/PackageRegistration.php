<?php

namespace App\Models\Package;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'user_id',
        'status',
        'billing_period',
        'active_from',
        'active_until',
        'used_users',
        'used_campaigns',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'active_from' => 'date',
            'active_until' => 'date',
        ];
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(PackagePayment::class, 'package_registration_id');
    }

    public function logs()
    {
        return $this->hasMany(PackageRegistrationLog::class, 'package_registration_id')->orderByDesc('created_at');
    }

    protected static function newFactory()
    {
        return \Database\Factories\Package\PackageRegistrationFactory::new();
    }
}
