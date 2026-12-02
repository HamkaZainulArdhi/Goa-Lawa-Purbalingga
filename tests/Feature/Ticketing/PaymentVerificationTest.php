<?php

namespace Tests\Feature\Ticketing;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\PaymentStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Services\BookingService;
use Modules\Ticketing\Services\PaymentVerificationService;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_admin_can_verify_an_exact_payment_and_issue_tickets(): void
    {
        $product = Product::factory()->create(['price' => 25000]);
        $result = $this->createBooking($product, 2);
        $booking = $result['booking'];
        $admin = User::factory()->admin()->create();

        $tickets = app(PaymentVerificationService::class)->verify(
            $booking,
            $admin,
            $booking->total_amount,
            'REF-VERIFY-001',
            'Transfer BCA',
        );

        $this->assertCount(2, $tickets);
        $this->assertSame(BookingStatus::PAID, $booking->refresh()->status);
        $this->assertNotNull($booking->paid_at);
        $this->assertSame(PaymentStatus::VERIFIED, $booking->latestPayment->status);
        $this->assertSame('REF-VERIFY-001', $booking->latestPayment->bank_reference);
        $this->assertSame($admin->id, $booking->latestPayment->verified_by);
        $this->assertDatabaseCount('tickets', 2);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'payment.verified',
            'entity_id' => $booking->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.issued',
            'entity_id' => $booking->id,
        ]);

        $pdfResponse = $this->get(route('ticketing.bookings.pdf', $result['token']));
        $pdfResponse->assertOk();
        $pdfResponse->assertDownload('tiket-'.$booking->booking_number.'.pdf');

        $qrResponse = $this->get(route('ticketing.bookings.ticket.qr', [$result['token'], $tickets->first()]));
        $qrResponse->assertOk();
        $qrResponse->assertHeader('content-type', 'image/png');
    }

    public function test_payment_amount_must_match_the_booking_total(): void
    {
        $product = Product::factory()->create(['price' => 25000]);
        $booking = $this->createBooking($product, 1)['booking'];
        $admin = User::factory()->admin()->create();

        try {
            app(PaymentVerificationService::class)->verify($booking, $admin, 24000, 'REF-WRONG-001');
            $this->fail('Verifikasi seharusnya gagal untuk nominal yang tidak sesuai.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('amount', $exception->errors());
        }

        $this->assertSame(BookingStatus::PENDING, $booking->refresh()->status);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_bank_reference_must_be_unique(): void
    {
        $product = Product::factory()->create(['price' => 25000]);
        $admin = User::factory()->admin()->create();

        $first = $this->createBooking($product, 1);
        app(PaymentVerificationService::class)->verify($first['booking'], $admin, 25000, 'REF-DUPLICATE-001');

        $second = $this->createBooking($product, 1);

        $this->expectException(ValidationException::class);

        app(PaymentVerificationService::class)->verify($second['booking'], $admin, 25000, 'REF-DUPLICATE-001');
    }

    public function test_expired_booking_must_be_extended_before_verification(): void
    {
        $product = Product::factory()->create(['price' => 25000]);
        $booking = $this->createBooking($product, 1)['booking'];
        $admin = User::factory()->admin()->create();

        $this->travel(16)->minutes();

        try {
            app(PaymentVerificationService::class)->verify($booking, $admin, 25000, 'REF-EXPIRED-001');
            $this->fail('Verifikasi seharusnya gagal untuk pesanan yang kedaluwarsa.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('amount', $exception->errors());
        }

        app(BookingService::class)->extend($booking, $admin, 15);

        $tickets = app(PaymentVerificationService::class)->verify($booking->refresh(), $admin, 25000, 'REF-EXPIRED-001');

        $this->assertCount(1, $tickets);
        $this->assertSame(BookingStatus::PAID, $booking->refresh()->status);
    }

    /**
     * @return array{booking: Booking, token: string}
     */
    private function createBooking(Product $product, int $quantity): array
    {
        return app(BookingService::class)->create($product, [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.test',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'quantity' => $quantity,
        ]);
    }
}
