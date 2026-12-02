<?php

namespace Modules\Ticketing\Events;

class TicketPaymentConfirmed extends BookingOrderEvent
{
    public function broadcastAs(): string
    {
        return 'TicketPaymentConfirmed';
    }
}
