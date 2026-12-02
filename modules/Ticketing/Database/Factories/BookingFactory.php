<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Models\Booking;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'booking_number' => 'GLW-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'access_token_hash' => hash('sha256', Str::random(64)),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->numerify('08##########'),
            'customer_email' => fake()->safeEmail(),
            'visit_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'total_amount' => 25000,
            'status' => BookingStatus::PENDING,
            'payment_due_at' => now()->addMinutes(15),
            'paid_at' => null,
            'cancelled_at' => null,
            'notes' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (): array => [
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);
    }
}
