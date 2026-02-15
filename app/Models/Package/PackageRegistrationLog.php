<?php

namespace App\Models\Package;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageRegistrationLog extends Model
{
    use HasFactory;

    protected $table = 'package_registration_logs';

    protected $fillable = [
        'package_registration_id',
        'limit_users',
        'limit_campaigns',
        'used_users',
        'used_campaigns',
        'action',
        'notes',
    ];

    public function packageRegistration()
    {
        return $this->belongsTo(PackageRegistration::class, 'package_registration_id');
    }

    protected static function newFactory()
    {
        return \Database\Factories\Package\PackageRegistrationLogFactory::new();
    }
}
