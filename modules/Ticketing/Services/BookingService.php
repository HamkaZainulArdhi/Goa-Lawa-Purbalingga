<?php

namespace Modules\Ticketing\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\PaymentStatus;
use Modules\Ticketing\Events\TicketOrderCancelled;
use Modules\Ticketing\Events\TicketOrderCreated;
use Modules\Ticketing\Events\TicketOrderExpired;
use Modules\Ticketing\Events\TicketOrderExtended;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;

class BookingService
{
    public function __construct(
        private readonly QrisService $qris,
    ) {}

    /**
     * @param  array{customer_name: string, customer_phone: string, customer_email?: ?string, visit_date: string, quantity: int}  $data
     * @return array{booking: Booking, token: string}
     */
    public function create(Product $product, array $data): array
    {
        if (! $product->is_active || $product->trashed()) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk ini sedang tidak tersedia.',
            ]);
        }

        $quantity = (int) $data['quantity'];
        $maxTickets = (int) config('ticketing.max_tickets_per_booking', 10);

        if ($quantity < 1 || $quantity > $maxTickets) {
            throw ValidationException::withMessages([
                'quantity' => "Jumlah tiket harus antara 1 sampai {$maxTickets}.",
            ]);
        }

        $visitDate = Carbon::parse($data['visit_date'], 'Asia/Jakarta')->startOfDay();
        $today = now('Asia/Jakarta')->startOfDay();
        $maxDate = $today->copy()->addDays((int) config('ticketing.max_visit_days_ahead', 90));

        if ($visitDate->lt($today) || $visitDate->gt($maxDate)) {
            throw ValidationException::withMessages([
                'visit_date' => 'Tanggal kunjungan harus hari ini atau maksimal '.$maxDate->translatedFormat('d F Y').'.',
            ]);
        }

        $result = DB::transaction(function () use ($product, $data, $quantity, $visitDate): array {
            $total = $product->price * $quantity;
            $token = Str::random(64);
            $dueAt = now()->addMinutes((int) config('ticketing.payment_window_minutes', 15));
            $qrisPayload = $this->qris->buildPayload(
                config('ticketing.qris.static_payload'),
                $total,
            );

            $booking = Booking::create([
                'booking_number' => $this->generateBookingNumber(),
                'access_token_hash' => hash('sha256', $token),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'visit_date' => $visitDate->toDateString(),
                'total_amount' => $total,
                'status' => BookingStatus::PENDING,
                'payment_due_at' => $dueAt,
            ]);

            $booking->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_type' => $product->type,
                'unit_price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $total,
            ]);

            $booking->payments()->create([
                'amount' => $total,
                'status' => PaymentStatus::PENDING,
                'qris_payload' => $qrisPayload,
                'expires_at' => $dueAt,
            ]);

            AuditLogger::log('booking.created', $booking, [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $quantity,
                'total_amount' => $total,
            ]);

            return ['booking' => $booking->fresh(['items', 'latestPayment']), 'token' => $token];
        });

        TicketOrderCreated::dispatch($result['booking']);

        return $result;
    }

    public function findByToken(string $token): ?Booking
    {
        $token = trim($token);

        if ($token === '') {
            return null;
        }

        return Booking::query()
            ->where('access_token_hash', hash('sha256', $token))
            ->first();
    }

    public function expireIfDue(Booking $booking): Booking
    {
        if (! $booking->isPending() || $booking->payment_due_at === null || $booking->payment_due_at->isFuture()) {
            return $booking;
        }

        $expired = DB::transaction(function () use ($booking): Booking {
            $locked = Booking::query()->lockForUpdate()->find($booking->id);

            if (! $locked || ! $locked->isPending() || $locked->payment_due_at === null || $locked->payment_due_at->isFuture()) {
                return $locked ?? $booking;
            }

            $locked->update(['status' => BookingStatus::EXPIRED]);
            $locked->payments()
                ->where('status', PaymentStatus::PENDING)
                ->update(['status' => PaymentStatus::EXPIRED]);

            AuditLogger::log('booking.expired', $locked);

            return $locked->fresh();
        });

        if ($expired->status === BookingStatus::EXPIRED) {
            TicketOrderExpired::dispatch($expired);
        }

        return $expired;
    }

    public function extend(Booking $booking, User $admin, ?int $minutes = null): Booking
    {
        $minutes = max(1, min(1440, $minutes ?? (int) config('ticketing.payment_window_minutes', 15)));

        $extended = DB::transaction(function () use ($booking, $admin, $minutes): Booking {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if (! in_array($locked->status, [BookingStatus::PENDING, BookingStatus::EXPIRED], true)) {
                throw ValidationException::withMessages([
                    'booking' => 'Hanya pesanan yang belum dibayar yang dapat diperpanjang.',
                ]);
            }

            $dueAt = now()->addMinutes($minutes);

            $locked->update([
                'status' => BookingStatus::PENDING,
                'payment_due_at' => $dueAt,
            ]);

            $payment = $locked->payments()->latest()->first();

            if ($payment) {
                $payment->update([
                    'status' => in_array($payment->status, [PaymentStatus::EXPIRED, PaymentStatus::REJECTED], true)
                        ? PaymentStatus::PENDING
                        : $payment->status,
                    'expires_at' => $dueAt,
                ]);
            }

            AuditLogger::log('booking.extended', $locked, [
                'minutes' => $minutes,
                'payment_due_at' => $dueAt->toIso8601String(),
                'extended_by' => $admin->id,
            ], $admin);

            return $locked->fresh(['items', 'latestPayment']);
        });

        TicketOrderExtended::dispatch($extended);

        return $extended;
    }

    public function cancel(Booking $booking, User $admin): Booking
    {
        $cancelled = DB::transaction(function () use ($booking, $admin): Booking {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if (! in_array($locked->status, [BookingStatus::PENDING, BookingStatus::EXPIRED], true)) {
                throw ValidationException::withMessages([
                    'booking' => 'Hanya pesanan yang belum dibayar yang dapat dibatalkan.',
                ]);
            }

            $locked->update([
                'status' => BookingStatus::CANCELLED,
                'cancelled_at' => now(),
            ]);

            $locked->payments()
                ->where('status', PaymentStatus::PENDING)
                ->update(['status' => PaymentStatus::EXPIRED]);

            AuditLogger::log('booking.cancelled', $locked, [
                'cancelled_by' => $admin->id,
            ], $admin);

            return $locked->fresh();
        });

        TicketOrderCancelled::dispatch($cancelled);

        return $cancelled;
    }

    private function generateBookingNumber(): string
    {
        do {
            $number = 'GLW-'.now('Asia/Jakarta')->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Booking::query()->where('booking_number', $number)->exists());

        return $number;
    }
}
