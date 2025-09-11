<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PlanSeeder::class,
            AmenitySeeder::class,
            SpaceRoomSeeder::class,
            MemberSeeder::class,
            BookingPaymentSeeder::class,
            RoomSeeder::class,
        ]);
    }    
}
