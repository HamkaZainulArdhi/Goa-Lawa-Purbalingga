<?php

namespace Modules\Ticketing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\BookingItem;
use Modules\Ticketing\Models\Ticket;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'booking_item_id' => BookingItem::factory(),
            'ticket_number' => 'TKT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'qr_token_hash' => hash('sha256', Str::random(64)),
            'qr_image_path' => null,
            'status' => TicketStatus::ACTIVE,
            'visit_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'sequence' => 1,
            'issued_at' => now(),
        ];
    }
}
