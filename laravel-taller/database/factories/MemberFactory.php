<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // genera usuario asociado
            'plan_id' => Plan::inRandomOrder()->first()?->id ?? Plan::factory(), // asigna plan existente o crea uno
            'company' => $this->faker->company(),
            'joined_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
