<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Member;
use App\Models\Room;

class BookingPaymentSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 10 reservas válidas
        Booking::factory(10)->create()->each(function ($booking) {
            // Con 50% de probabilidad le asignamos un pago
            if (rand(0,1)) {
                Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => rand(50, 500),
                    'method' => fake()->randomElement(['card','cash','transfer']),
                    'paid_at' => now(),
                ]);
            }
        });
    }
}
