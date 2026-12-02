<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticketing\Enums\PaymentStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Payment;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => 25000,
            'status' => PaymentStatus::PENDING,
            'qris_payload' => null,
            'qris_image_path' => null,
            'bank_reference' => null,
            'verified_by' => null,
            'verified_at' => null,
            'expires_at' => now()->addMinutes(15),
            'notes' => null,
        ];
    }
}
