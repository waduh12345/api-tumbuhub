<?php

namespace Database\Factories\Package;

use App\Models\Package\PackageRegistration;
use App\Models\Package\PackageRegistrationLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package\PackageRegistrationLog>
 */
class PackageRegistrationLogFactory extends Factory
{
    protected $model = PackageRegistrationLog::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'package_registration_id' => PackageRegistration::factory(),
            'limit_users' => fake()->numberBetween(1, 20),
            'limit_campaigns' => fake()->numberBetween(1, 10),
            'used_users' => fake()->numberBetween(0, 10),
            'used_campaigns' => fake()->numberBetween(0, 5),
            'action' => fake()->randomElement(['user_added', 'campaign_added', 'manual', 'snapshot']),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }
}
