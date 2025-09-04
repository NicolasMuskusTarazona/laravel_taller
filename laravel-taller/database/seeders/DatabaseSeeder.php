<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CamperSeeder::class);
    }
    
}
// Generar el funcionamiento de los datos RANDOMS
// luego php artisan migrate:fresh --seed
