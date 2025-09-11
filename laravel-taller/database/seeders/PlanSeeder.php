<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'Basic', 'price' => 99, 'guest_passes' => 1, 'monthly_hours' => 10],
            ['name' => 'Pro', 'price' => 249, 'guest_passes' => 3, 'monthly_hours' => 30],
            ['name' => 'Enterprise', 'price' => 799, 'guest_passes' => 10, 'monthly_hours' => 100],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['name' => $plan['name']], // condición para verificar duplicados
                $plan                        // datos a insertar o actualizar
            );
        }
    }
}
