<?php

namespace Modules\Ticketing\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Ticketing\Models\Booking;

/**
 * Base class for booking lifecycle events that feed the admin pending-orders table.
 *
 * The event is broadcast on a private channel and queued, so the websocket
 * round-trip never blocks the checkout or payment flow. The payload only
 * contains non-sensitive order metadata; the dashboard re-reads the database
 * instead of trusting the payload.
 */
abstract class BookingOrderEvent implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Booking $booking,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('ticketing.orders');
    }

    /**
     * The client-facing event name, matched by the Livewire echo listeners.
     */
    abstract public function broadcastAs(): string;

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->booking->id,
            'booking_number' => $this->booking->booking_number,
            'status' => $this->booking->status->value,
            'visit_date' => $this->booking->visit_date?->toDateString(),
            'total_amount' => $this->booking->total_amount,
            'created_at' => $this->booking->created_at?->toIso8601String(),
        ];
    }
}
