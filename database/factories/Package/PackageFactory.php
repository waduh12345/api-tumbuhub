<?php

namespace Database\Factories\Package;

use App\Models\Package\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package\Package>
 */
class PackageFactory extends Factory
{
    protected $model = Package::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'number' => fake()->numberBetween(1, 12),
            'price_month' => fake()->randomFloat(2, 10, 100),
            'price_year' => fake()->randomFloat(2, 100, 1000),
            'price_discount_month' => null,
            'price_discount_year' => null,
            'status' => true,
            'max_users' => fake()->numberBetween(1, 20),
            'max_campaigns' => fake()->numberBetween(1, 10),
        ];
    }
}
