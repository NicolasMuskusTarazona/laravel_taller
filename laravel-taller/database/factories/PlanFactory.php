<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Plan;

class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        return [
            'name'          => fake()->randomElement(['Basic', 'Pro', 'Enterprise', 'Custom', 'VIP']),
            'monthly_hours' => fake()->numberBetween(10, 100),
            'guest_passes'  => fake()->numberBetween(1, 10),
            'price'         => fake()->randomFloat(2, 50, 1000),
        ];
    }
}
