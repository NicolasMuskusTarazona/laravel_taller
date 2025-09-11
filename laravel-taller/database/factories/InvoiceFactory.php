<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Invoice;
use App\Models\Booking;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $issuedAt = fake()->dateTimeBetween('-1 month', 'now');
        $dueAt = (clone $issuedAt)->modify('+15 days');

        return [
            'booking_id' => Booking::factory(),
            'amount'     => fake()->randomFloat(2, 50, 1000),
            'status'     => fake()->randomElement(['paid', 'pending', 'overdue']),
            'issued_at'  => $issuedAt,
            'due_at'     => $dueAt,
        ];
    }
}
