<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Space;

class SpaceSeeder extends Seeder
{
    public function run(): void
    {
        Space::create([
            'name' => 'Sede Principal',
            'address' => 'Calle 123',
        ]);
        Space::create([
            'name' => 'Sede Norte',
            'address' => 'Avenida 456',
        ]);
    }
}
