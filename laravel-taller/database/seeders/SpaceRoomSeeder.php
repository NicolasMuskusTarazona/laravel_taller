<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Space;
use App\Models\Room;
use App\Models\Amenity;

class SpaceRoomSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 2–3 espacios
        Space::factory(3)->create()->each(function ($space) {
            // Cada espacio tendrá entre 3–5 salas
            Room::factory(rand(3,5))->create([
                'space_id' => $space->id,
            ])->each(function ($room) {
                // Asignar de 1–3 amenidades aleatorias
                $amenities = Amenity::inRandomOrder()->take(rand(1,3))->pluck('id');
                $room->amenities()->attach($amenities);
            });
        });
    }
}
