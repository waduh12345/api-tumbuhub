<?php

namespace App\Models\Package;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'number',
        'price_month',
        'price_year',
        'price_discount_month',
        'price_discount_year',
        'status',
        'max_users',
        'max_campaigns',
    ];

    protected function casts(): array
    {
        return [
            'price_month' => 'float',
            'price_year' => 'float',
            'price_discount_month' => 'float',
            'price_discount_year' => 'float',
            'status' => 'boolean',
        ];
    }

    public function features()
    {
        return $this->hasMany(PackageFeature::class)->orderBy('nomor');
    }

    public function registrations()
    {
        return $this->hasMany(PackageRegistration::class);
    }

    protected static function newFactory()
    {
        return \Database\Factories\Package\PackageFactory::new();
    }
}
