<?php

namespace Modules\Ticketing\Events;

class TicketOrderExpired extends BookingOrderEvent
{
    public function broadcastAs(): string
    {
        return 'TicketOrderExpired';
    }
}
