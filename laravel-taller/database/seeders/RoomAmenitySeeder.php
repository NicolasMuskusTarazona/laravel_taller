<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Amenity;

class RoomAmenitySeeder extends Seeder
{
    public function run()
    {
        // Crear una sala de prueba
        $room = Room::create([
            'name' => 'Sala Norte 301',
            'capacity' => 10,
            'type' => 'meeting',
            'is_active' => 1
        ]);

        // Crear un amenity de prueba
        $amenity = Amenity::create([
            'name' => 'Proyector HD',
            'description' => 'Proyector para reuniones',
            'is_active' => 1
        ]);

        // Relacionarlos
        $room->amenities()->attach($amenity->id);
    }
}
