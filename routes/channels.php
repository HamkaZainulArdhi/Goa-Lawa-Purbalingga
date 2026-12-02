<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\Ticketing\Broadcasting\TicketingOrderChannel;

Broadcast::channel('ticketing.orders', TicketingOrderChannel::class);
