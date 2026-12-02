<?php

namespace Modules\Ticketing\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Ticket;

class TicketIssuanceService
{
    public function __construct(
        private readonly QrisService $qris,
    ) {}

    /**
     * @return Collection<int, Ticket>
     */
    public function issue(Booking $booking): Collection
    {
        return DB::transaction(function () use ($booking): Collection {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($locked->status !== BookingStatus::PAID) {
                throw new \RuntimeException('Tiket hanya dapat diterbitkan untuk pesanan yang sudah lunas.');
            }

            if ($locked->tickets()->exists()) {
                return $locked->tickets()->get();
            }

            $disk = (string) config('ticketing.storage.qr_disk', 'local');
            $tickets = collect();

            foreach ($locked->items()->get() as $item) {
                for ($sequence = 1; $sequence <= $item->quantity; $sequence++) {
                    $rawToken = bin2hex(random_bytes(32));
                    $ticketNumber = $this->generateTicketNumber();

                    $ticket = $locked->tickets()->create([
                        'booking_item_id' => $item->id,
                        'ticket_number' => $ticketNumber,
                        'qr_token_hash' => hash('sha256', $rawToken),
                        'status' => TicketStatus::ACTIVE,
                        'visit_date' => $locked->visit_date,
                        'sequence' => $sequence,
                        'issued_at' => now(),
                    ]);

                    $path = 'ticketing/qr/'.$locked->booking_number.'/'.$ticketNumber.'.png';
                    $png = $this->qris->png($rawToken, 12);

                    Storage::disk($disk)->put($path, $png);
                    $ticket->update(['qr_image_path' => $path]);

                    $tickets->push($ticket->fresh());
                }
            }

            AuditLogger::log('ticket.issued', $locked, [
                'ticket_count' => $tickets->count(),
            ]);

            return $tickets;
        });
    }

    private function generateTicketNumber(): string
    {
        do {
            $number = 'TKT-'.now('Asia/Jakarta')->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Ticket::query()->where('ticket_number', $number)->exists());

        return $number;
    }
}
