<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        Room::create([
            'space_id' => 1,
            'name' => 'Sala Norte 301',
            'capacity' => 10,
            'type' => 'meeting',
            'is_active' => true
        ]);

        Room::create([
            'space_id' => 2,
            'name' => 'Sala Principal 101',
            'capacity' => 20,
            'type' => 'auditorium',
            'is_active' => true
        ]);

    }
}
