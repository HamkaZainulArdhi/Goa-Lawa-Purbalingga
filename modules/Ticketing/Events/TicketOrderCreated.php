<?php

namespace Modules\Ticketing\Events;

class TicketOrderCreated extends BookingOrderEvent
{
    public function broadcastAs(): string
    {
        return 'TicketOrderCreated';
    }
}
