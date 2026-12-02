<?php

namespace Modules\Ticketing\Services;

use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Facades\Storage;
use Modules\Ticketing\Models\Booking;

class TicketPdfService
{
    public function make(Booking $booking): PDF
    {
        $booking->load(['items', 'tickets.bookingItem']);

        $disk = (string) config('ticketing.storage.qr_disk', 'local');

        $tickets = $booking->tickets->map(function ($ticket) use ($disk): array {
            $qrDataUri = null;

            if ($ticket->qr_image_path && Storage::disk($disk)->exists($ticket->qr_image_path)) {
                $qrDataUri = 'data:image/png;base64,'.base64_encode(
                    Storage::disk($disk)->get($ticket->qr_image_path),
                );
            }

            return [
                'ticket' => $ticket,
                'qr' => $qrDataUri,
            ];
        });

        return PdfFacade::loadView('ticketing::pdf.tickets', [
            'booking' => $booking,
            'tickets' => $tickets,
        ])->setPaper('a4');
    }
}
