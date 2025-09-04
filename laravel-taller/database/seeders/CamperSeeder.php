<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Camper;

class CamperSeeder extends Seeder
{
    public function run(): void
    {
        Camper::factory()->count(10)->create();
    }
}
// CANTIDAD DATOS RANDOMS
// Generar cantidad de los datos randoms ( 10 )