<?php

namespace App\Models\Package;

use Illuminate\Database\Eloquent\Model;

class PackageFeature extends Model
{
    protected $fillable = [
        'package_id',
        'label',
        'value',
        'nomor',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
