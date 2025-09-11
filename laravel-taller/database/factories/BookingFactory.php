<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Member;
use App\Models\Room;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('+1 day', '+10 days');
        $end   = (clone $start)->modify('+2 hours');
        
        return [
            'member_id' => Member::factory(),
            'room_id'   => Room::factory(),
            'start_at'  => $start,
            'end_at'    => $end,
            'status'    => 'pending',
        ];
    }
}
