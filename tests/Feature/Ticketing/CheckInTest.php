<?php

namespace Tests\Feature\Ticketing;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Models\Ticket;
use Modules\Ticketing\Services\BookingService;
use Modules\Ticketing\Services\CheckInService;
use Modules\Ticketing\Services\TicketIssuanceService;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_officer_can_check_in_a_paid_ticket_for_today(): void
    {
        $officer = User::factory()->petugas()->create();
        [$ticket, $rawToken] = $this->makeTicket(now('Asia/Jakarta')->toDateString());

        $result = app(CheckInService::class)->validate($rawToken, $officer, '127.0.0.1', 'PHPUnit');

        $this->assertTrue($result->success);
        $this->assertSame('success', $result->code);
        $this->assertSame(TicketStatus::USED, $ticket->refresh()->status);
        $this->assertDatabaseHas('check_ins', [
            'ticket_id' => $ticket->id,
            'checked_in_by' => $officer->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'checkin.success',
            'entity_id' => $ticket->id,
        ]);
    }

    public function test_ticket_cannot_be_checked_in_twice(): void
    {
        $officer = User::factory()->petugas()->create();
        [$ticket, $rawToken] = $this->makeTicket(now('Asia/Jakarta')->toDateString());

        app(CheckInService::class)->validate($rawToken, $officer);
        $second = app(CheckInService::class)->validate($rawToken, $officer);

        $this->assertFalse($second->success);
        $this->assertSame('used', $second->code);
        $this->assertSame(1, $ticket->checkIn()->count());
    }

    public function test_ticket_for_another_date_is_rejected(): void
    {
        $officer = User::factory()->petugas()->create();
        [$ticket, $rawToken] = $this->makeTicket(now('Asia/Jakarta')->addDay()->toDateString());

        $result = app(CheckInService::class)->validate($rawToken, $officer);

        $this->assertFalse($result->success);
        $this->assertSame('wrong_date', $result->code);
        $this->assertSame(TicketStatus::ACTIVE, $ticket->refresh()->status);
    }

    public function test_unpaid_ticket_is_rejected(): void
    {
        $officer = User::factory()->petugas()->create();
        [$ticket, $rawToken] = $this->makeTicket(now('Asia/Jakarta')->toDateString());

        $ticket->booking->update(['status' => BookingStatus::PENDING]);

        $result = app(CheckInService::class)->validate($rawToken, $officer);

        $this->assertFalse($result->success);
        $this->assertSame('unpaid', $result->code);
        $this->assertSame(TicketStatus::ACTIVE, $ticket->refresh()->status);
    }

    public function test_cancelled_ticket_is_rejected(): void
    {
        $officer = User::factory()->petugas()->create();
        [$ticket, $rawToken] = $this->makeTicket(now('Asia/Jakarta')->toDateString());

        $ticket->update(['status' => TicketStatus::CANCELLED]);

        $result = app(CheckInService::class)->validate($rawToken, $officer);

        $this->assertFalse($result->success);
        $this->assertSame('cancelled', $result->code);
    }

    public function test_unknown_token_is_rejected_and_audited(): void
    {
        $officer = User::factory()->petugas()->create();

        $result = app(CheckInService::class)->validate('not-a-real-token', $officer);

        $this->assertFalse($result->success);
        $this->assertSame('not_found', $result->code);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'checkin.failed',
            'actor_id' => $officer->id,
        ]);
    }

    /**
     * @return array{0: Ticket, 1: string, 2: Booking}
     */
    private function makeTicket(string $visitDate): array
    {
        $product = Product::factory()->create(['price' => 25000]);

        $booking = app(BookingService::class)->create($product, [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'visit_date' => $visitDate,
            'quantity' => 1,
        ])['booking'];

        $booking->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        $ticket = app(TicketIssuanceService::class)->issue($booking)->firstOrFail();

        $rawToken = 'test-token-'.Str::uuid()->toString();
        $ticket->update(['qr_token_hash' => hash('sha256', $rawToken)]);

        return [$ticket->fresh(['booking', 'bookingItem']), $rawToken, $booking];
    }
}
