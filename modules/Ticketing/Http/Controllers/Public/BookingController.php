<?php

namespace Modules\Ticketing\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Modules\Ticketing\Http\Requests\StoreBookingRequest;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Models\Ticket;
use Modules\Ticketing\Services\BookingService;
use Modules\Ticketing\Services\QrisService;
use Modules\Ticketing\Services\TicketPdfService;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, BookingService $bookings)
    {
        $product = Product::query()->active()->findOrFail($request->integer('product_id'));

        $result = $bookings->create($product, $request->validated());

        return redirect()
            ->route('ticketing.bookings.show', $result['token'])
            ->with('status', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function show(string $token, BookingService $bookings)
    {
        $booking = $this->findBooking($token, $bookings);

        $booking->load([
            'items',
            'latestPayment',
            'tickets.bookingItem',
        ]);

        $qrisDataUri = null;

        if ($booking->latestPayment?->qris_payload) {
            $qrisDataUri = app(QrisService::class)->dataUri($booking->latestPayment->qris_payload, 8);
        }

        return view('ticketing::public.booking.show', [
            'token' => $token,
            'booking' => $booking,
            'qrisDataUri' => $qrisDataUri,
            'bank' => config('ticketing.bank'),
        ]);
    }

    public function status(string $token, BookingService $bookings): JsonResponse
    {
        $booking = $this->findBooking($token, $bookings);

        return response()->json([
            'status' => $booking->status->value,
            'status_label' => $booking->status->label(),
            'is_paid' => $booking->isPaid(),
            'is_expired' => $booking->isExpired(),
            'is_cancelled' => $booking->status->value === 'cancelled',
            'payment_due_at' => $booking->payment_due_at?->toIso8601String(),
            'paid_at' => $booking->paid_at?->toIso8601String(),
            'ticket_count' => $booking->tickets()->count(),
        ]);
    }

    public function qris(string $token, BookingService $bookings, QrisService $qris)
    {
        $booking = $this->findBooking($token, $bookings);
        $payload = $booking->latestPayment?->qris_payload;

        abort_if(blank($payload), 404);

        return response($qris->png($payload, 10), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }

    public function qr(string $token, Ticket $ticket, BookingService $bookings)
    {
        $booking = $this->findBooking($token, $bookings);

        abort_unless($ticket->booking_id === $booking->id, 404);

        $disk = (string) config('ticketing.storage.qr_disk', 'local');

        abort_unless($ticket->qr_image_path && Storage::disk($disk)->exists($ticket->qr_image_path), 404);

        return Storage::disk($disk)->response($ticket->qr_image_path, null, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function pdf(string $token, BookingService $bookings, TicketPdfService $pdf)
    {
        $booking = $this->findBooking($token, $bookings);

        abort_unless($booking->isPaid(), 404);
        abort_if($booking->tickets()->count() === 0, 404);

        return $pdf->make($booking)->download('tiket-'.$booking->booking_number.'.pdf');
    }

    private function findBooking(string $token, BookingService $bookings): Booking
    {
        $booking = $bookings->findByToken($token);

        abort_if($booking === null, 404);

        return $bookings->expireIfDue($booking);
    }
}
