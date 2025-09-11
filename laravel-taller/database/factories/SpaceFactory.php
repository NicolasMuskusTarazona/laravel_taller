<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SpaceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'    => fake()->company(),
            'address' => fake()->address(),
        ];
    }
}
