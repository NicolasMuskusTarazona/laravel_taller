<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Space;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'space_id' => Space::factory(),
            'name'     => fake()->unique()->bothify('Sala-###'),
            'capacity' => fake()->numberBetween(2, 30),
            'type'     => fake()->randomElement(['meeting','workshop','phonebooth','auditorium']),
            'is_active'=> true,
        ];
    }
}
