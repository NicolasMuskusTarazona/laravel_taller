<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;
use App\Models\Plan;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(10)->create()->each(function ($user) {
            Member::create([
                'user_id' => $user->id,
                'plan_id' => Plan::inRandomOrder()->first()->id,
                'joined_at' => now(),
            ]);
        });
    }
}
    