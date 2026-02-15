<?php

namespace Database\Factories\Package;

use App\Models\Package\Package;
use App\Models\Package\PackageRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package\PackageRegistration>
 */
class PackageRegistrationFactory extends Factory
{
    protected $model = PackageRegistration::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'package_id' => Package::factory(),
            'user_id' => null,
            'status' => true,
            'used_users' => 0,
            'used_campaigns' => 0,
        ];
    }
}
