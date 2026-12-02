<?php

namespace Modules\Ticketing\Services;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\PaymentStatus;
use Modules\Ticketing\Events\TicketPaymentConfirmed;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Payment;
use Modules\Ticketing\Models\Ticket;

class PaymentVerificationService
{
    public function __construct(
        private readonly TicketIssuanceService $tickets,
    ) {}

    /**
     * @return Collection<int, Ticket>
     */
    public function verify(
        Booking $booking,
        User $admin,
        int $amount,
        string $bankReference,
        ?string $notes = null,
    ): Collection {
        $verified = null;

        $tickets = DB::transaction(function () use ($booking, $admin, $amount, $bankReference, $notes, &$verified): Collection {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($locked->isExpired() || ($locked->isPending() && $locked->payment_due_at?->isPast())) {
                throw ValidationException::withMessages([
                    'amount' => 'Pesanan sudah kedaluwarsa. Perpanjang pesanan terlebih dahulu sebelum verifikasi.',
                ]);
            }

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'amount' => 'Hanya pesanan yang menunggu pembayaran yang dapat diverifikasi.',
                ]);
            }

            if ($amount !== $locked->total_amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran harus sama persis dengan total pesanan (Rp'.number_format($locked->total_amount, 0, ',', '.').').',
                ]);
            }

            if (Payment::query()->where('bank_reference', $bankReference)->exists()) {
                throw ValidationException::withMessages([
                    'bank_reference' => 'Referensi bank ini sudah dipakai pada pembayaran lain.',
                ]);
            }

            $payment = $locked->payments()
                ->where('status', PaymentStatus::PENDING)
                ->latest()
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw ValidationException::withMessages([
                    'amount' => 'Tidak ada pembayaran yang menunggu verifikasi.',
                ]);
            }

            try {
                $payment->update([
                    'status' => PaymentStatus::VERIFIED,
                    'bank_reference' => $bankReference,
                    'verified_by' => $admin->id,
                    'verified_at' => now(),
                    'notes' => $notes,
                ]);
            } catch (QueryException) {
                throw ValidationException::withMessages([
                    'bank_reference' => 'Referensi bank ini sudah dipakai pada pembayaran lain.',
                ]);
            }

            $locked->update([
                'status' => BookingStatus::PAID,
                'paid_at' => now(),
            ]);

            $tickets = $this->tickets->issue($locked);

            $verified = $locked;

            AuditLogger::log('payment.verified', $locked, [
                'payment_id' => $payment->id,
                'amount' => $amount,
                'bank_reference' => $bankReference,
                'verified_by' => $admin->id,
                'ticket_count' => $tickets->count(),
            ], $admin);

            return $tickets;
        });

        if ($verified instanceof Booking) {
            TicketPaymentConfirmed::dispatch($verified);
        }

        return $tickets;
    }
}
