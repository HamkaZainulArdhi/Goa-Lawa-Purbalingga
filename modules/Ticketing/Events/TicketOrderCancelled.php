<?php

namespace Modules\Ticketing\Events;

class TicketOrderCancelled extends BookingOrderEvent
{
    public function broadcastAs(): string
    {
        return 'TicketOrderCancelled';
    }
}
