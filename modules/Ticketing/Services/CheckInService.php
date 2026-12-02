<?php

namespace Modules\Ticketing\Services;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\CheckIn;
use Modules\Ticketing\Models\Ticket;

class CheckInService
{
    public function validate(
        string $rawToken,
        User $officer,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): CheckInResult {
        $rawToken = trim($rawToken);

        if ($rawToken === '') {
            return CheckInResult::failure('not_found', 'Token tiket tidak boleh kosong.');
        }

        $tokenHash = hash('sha256', $rawToken);

        return DB::transaction(function () use ($tokenHash, $officer, $ipAddress, $userAgent): CheckInResult {
            $ticket = Ticket::query()
                ->where('qr_token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                AuditLogger::log('checkin.failed', null, [
                    'reason' => 'not_found',
                    'token_hash_prefix' => substr($tokenHash, 0, 12),
                ], $officer);

                return CheckInResult::failure('not_found', 'Tiket tidak ditemukan.');
            }

            $ticket->load(['booking', 'bookingItem']);

            if ($ticket->status === TicketStatus::CANCELLED) {
                $this->auditFailure($ticket, $officer, 'cancelled');

                return CheckInResult::failure('cancelled', 'Tiket sudah dibatalkan.');
            }

            if ($ticket->status === TicketStatus::USED || $ticket->checkIn()->exists()) {
                $this->auditFailure($ticket, $officer, 'used');

                return CheckInResult::failure('used', 'Tiket ini sudah dipakai.');
            }

            if ($ticket->booking?->status !== BookingStatus::PAID) {
                $this->auditFailure($ticket, $officer, 'unpaid');

                return CheckInResult::failure('unpaid', 'Pesanan belum lunas.');
            }

            $today = now('Asia/Jakarta')->toDateString();

            if ($ticket->visit_date?->toDateString() !== $today) {
                $this->auditFailure($ticket, $officer, 'wrong_date', [
                    'visit_date' => $ticket->visit_date?->toDateString(),
                    'today' => $today,
                ]);

                return CheckInResult::failure(
                    'wrong_date',
                    'Tiket ini bukan untuk tanggal kunjungan hari ini.',
                );
            }

            try {
                CheckIn::create([
                    'ticket_id' => $ticket->id,
                    'checked_in_by' => $officer->id,
                    'checked_in_at' => now(),
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                ]);
            } catch (QueryException) {
                $this->auditFailure($ticket, $officer, 'used');

                return CheckInResult::failure('used', 'Tiket ini sudah dipakai.');
            }

            $ticket->update(['status' => TicketStatus::USED]);

            AuditLogger::log('checkin.success', $ticket, [
                'ticket_number' => $ticket->ticket_number,
                'booking_number' => $ticket->booking?->booking_number,
                'customer_name' => $ticket->booking?->customer_name,
                'product_name' => $ticket->bookingItem?->product_name,
                'checked_in_by' => $officer->id,
            ], $officer);

            return CheckInResult::success($ticket->fresh(['booking', 'bookingItem']));
        });
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function auditFailure(Ticket $ticket, User $officer, string $reason, array $extra = []): void
    {
        AuditLogger::log('checkin.failed', $ticket, [
            'reason' => $reason,
            'ticket_number' => $ticket->ticket_number,
            'booking_number' => $ticket->booking?->booking_number,
            ...$extra,
        ], $officer);
    }
}
