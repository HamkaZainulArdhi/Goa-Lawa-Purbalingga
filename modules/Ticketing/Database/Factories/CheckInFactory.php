<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticketing\Models\CheckIn;
use Modules\Ticketing\Models\Ticket;

/**
 * @extends Factory<CheckIn>
 */
class CheckInFactory extends Factory
{
    protected $model = CheckIn::class;

    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'checked_in_by' => null,
            'checked_in_at' => now(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => 'PHPUnit',
        ];
    }
}
