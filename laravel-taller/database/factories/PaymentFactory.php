<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Payment;
use App\Models\Booking;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount'     => fake()->randomFloat(2, 50, 1000),
            'method'     => fake()->randomElement(['card', 'cash', 'paypal']),
            'paid_at'    => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
