<?php

namespace Tests\Feature\Ticketing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\PaymentStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Services\BookingService;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_only_lists_active_products(): void
    {
        $active = Product::factory()->create(['name' => 'Tiket Aktif']);
        $inactive = Product::factory()->inactive()->create(['name' => 'Tiket Nonaktif']);

        $this->get(route('ticketing.products.index'))
            ->assertOk()
            ->assertSee($active->name)
            ->assertDontSee($inactive->name);
    }

    public function test_customer_can_create_a_booking_from_the_public_page(): void
    {
        $product = Product::factory()->create([
            'price' => 25000,
            'is_active' => true,
        ]);

        $response = $this->post(route('ticketing.bookings.store'), [
            'product_id' => $product->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.test',
            'visit_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'quantity' => 2,
            'agree' => '1',
        ]);

        $booking = Booking::query()->firstOrFail();

        $response->assertRedirect();
        $this->assertStringStartsWith(url('/booking/'), (string) $response->headers->get('Location'));

        $this->assertSame('Budi Santoso', $booking->customer_name);
        $this->assertSame(50000, $booking->total_amount);
        $this->assertSame(BookingStatus::PENDING, $booking->status);
        $this->assertDatabaseHas('booking_items', [
            'booking_id' => $booking->id,
            'quantity' => 2,
            'subtotal' => 50000,
        ]);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 50000,
            'status' => PaymentStatus::PENDING->value,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'booking.created',
            'entity_id' => $booking->id,
        ]);
    }

    public function test_booking_page_requires_the_access_token(): void
    {
        $this->get('/booking/does-not-exist')->assertNotFound();
    }

    public function test_booking_expires_after_the_payment_window(): void
    {
        $product = Product::factory()->create();
        $result = app(BookingService::class)->create($product, [
            'customer_name' => 'Siti',
            'customer_phone' => '081200000000',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'quantity' => 1,
        ]);

        $this->travel(16)->minutes();

        $this->get(route('ticketing.bookings.show', $result['token']))->assertOk();

        $this->assertSame(BookingStatus::EXPIRED, $result['booking']->refresh()->status);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $result['booking']->id,
            'status' => PaymentStatus::EXPIRED->value,
        ]);
    }

    public function test_booking_rejects_more_than_ten_tickets(): void
    {
        $product = Product::factory()->create();

        $this->post(route('ticketing.bookings.store'), [
            'product_id' => $product->id,
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'quantity' => 11,
            'agree' => '1',
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('bookings', 0);
    }
}
