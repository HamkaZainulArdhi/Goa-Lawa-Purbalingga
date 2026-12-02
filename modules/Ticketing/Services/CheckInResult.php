<?php

namespace Modules\Ticketing\Services;

use Modules\Ticketing\Models\Ticket;

final class CheckInResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $code,
        public readonly string $message,
        public readonly ?Ticket $ticket = null,
    ) {}

    public static function success(Ticket $ticket): self
    {
        return new self(true, 'success', 'Check-in berhasil.', $ticket);
    }

    public static function failure(string $code, string $message): self
    {
        return new self(false, $code, $message);
    }

    /**
     * @return array{success: bool, code: string, message: string, ticket: array<string, mixed>|null}
     */
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'code' => $this->code,
            'message' => $this->message,
            'ticket' => $this->ticket ? [
                'ticket_number' => $this->ticket->ticket_number,
                'customer_name' => $this->ticket->booking?->customer_name,
                'product_name' => $this->ticket->bookingItem?->product_name,
                'visit_date' => $this->ticket->visit_date?->toDateString(),
                'status' => $this->ticket->status->value,
            ] : null,
        ];
    }
}
