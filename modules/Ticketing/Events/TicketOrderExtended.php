<?php

namespace Modules\Ticketing\Events;

class TicketOrderExtended extends BookingOrderEvent
{
    public function broadcastAs(): string
    {
        return 'TicketOrderExtended';
    }
}
