<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticketing\Models\PaymentWebhookEvent;

/**
 * @extends Factory<PaymentWebhookEvent>
 */
class PaymentWebhookEventFactory extends Factory
{
    protected $model = PaymentWebhookEvent::class;

    public function definition(): array
    {
        return [
            'payment_id' => null,
            'external_id' => fake()->uuid(),
            'payload' => ['status' => 'unused'],
            'processed_at' => null,
        ];
    }
}
