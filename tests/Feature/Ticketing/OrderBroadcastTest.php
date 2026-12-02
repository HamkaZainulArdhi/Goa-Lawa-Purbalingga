<?php

namespace Tests\Feature\Ticketing;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Broadcasting\BroadcastEvent;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Modules\Ticketing\Broadcasting\TicketingOrderChannel;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Events\TicketOrderCancelled;
use Modules\Ticketing\Events\TicketOrderCreated;
use Modules\Ticketing\Events\TicketOrderExpired;
use Modules\Ticketing\Events\TicketOrderExtended;
use Modules\Ticketing\Events\TicketPaymentConfirmed;
use Modules\Ticketing\Filament\Resources\BookingResource\Pages\ListBookings;
use Modules\Ticketing\Filament\Resources\BookingResource\Widgets\BookingOverview;
use Modules\Ticketing\Filament\Widgets\PendingActionsTable;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Services\BookingService;
use Modules\Ticketing\Services\PaymentVerificationService;
use Tests\TestCase;

/**
 * Real-time orders cannot rely on RefreshDatabase because it wraps every test
 * in a transaction, which would swallow all after-commit dispatches.
 */
class OrderBroadcastTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');

        Storage::fake('local');
    }

    public function test_creating_an_order_queues_a_broadcast_after_the_commit(): void
    {
        Queue::fake();

        $booking = $this->createBooking();

        Queue::assertPushed(BroadcastEvent::class, function (BroadcastEvent $job) use ($booking): bool {
            return $job->event instanceof TicketOrderCreated
                && $job->event->booking->is($booking)
                && $job->event->booking->status === BookingStatus::PENDING;
        });
    }

    public function test_no_broadcast_is_queued_when_the_transaction_rolls_back(): void
    {
        Queue::fake();

        DB::beginTransaction();

        $this->createBooking();

        $this->assertSame(1, Booking::query()->count());

        DB::rollBack();

        $this->assertSame(0, Booking::query()->count());
        Queue::assertNothingPushed();
    }

    public function test_a_rejected_booking_does_not_queue_a_broadcast(): void
    {
        Queue::fake();

        $product = Product::factory()->inactive()->create();

        try {
            $this->createBooking($product);
            $this->fail('An inactive product should not be bookable.');
        } catch (ValidationException) {
            // Expected.
        }

        $this->assertSame(0, Booking::query()->count());
        Queue::assertNothingPushed();
    }

    public function test_verifying_a_payment_broadcasts_the_confirmation(): void
    {
        Queue::fake();

        $booking = $this->createBooking();

        app(PaymentVerificationService::class)->verify(
            $booking,
            User::factory()->admin()->create(),
            $booking->total_amount,
            'REF-BROADCAST-1',
        );

        Queue::assertPushed(BroadcastEvent::class, function (BroadcastEvent $job): bool {
            return $job->event instanceof TicketPaymentConfirmed
                && $job->event->booking->status === BookingStatus::PAID;
        });
    }

    public function test_cancelling_an_order_broadcasts_the_cancellation(): void
    {
        Queue::fake();

        $booking = $this->createBooking();

        app(BookingService::class)->cancel($booking, User::factory()->admin()->create());

        Queue::assertPushed(BroadcastEvent::class, function (BroadcastEvent $job): bool {
            return $job->event instanceof TicketOrderCancelled
                && $job->event->booking->status === BookingStatus::CANCELLED;
        });
    }

    public function test_expiring_an_order_broadcasts_the_expiry(): void
    {
        Queue::fake();

        $booking = $this->createBooking();
        $booking->update(['payment_due_at' => now('Asia/Jakarta')->subMinute()]);

        app(BookingService::class)->expireIfDue($booking->fresh());

        Queue::assertPushed(BroadcastEvent::class, function (BroadcastEvent $job): bool {
            return $job->event instanceof TicketOrderExpired
                && $job->event->booking->status === BookingStatus::EXPIRED;
        });
    }

    public function test_extending_an_order_broadcasts_the_extension(): void
    {
        Queue::fake();

        $booking = $this->createBooking();

        app(BookingService::class)->extend($booking, User::factory()->admin()->create(), 30);

        Queue::assertPushed(BroadcastEvent::class, function (BroadcastEvent $job): bool {
            return $job->event instanceof TicketOrderExtended
                && $job->event->booking->status === BookingStatus::PENDING;
        });
    }

    public function test_order_events_use_a_private_channel_and_expose_no_customer_data(): void
    {
        $booking = $this->createBooking();

        $events = [
            TicketOrderCreated::class,
            TicketPaymentConfirmed::class,
            TicketOrderCancelled::class,
            TicketOrderExpired::class,
            TicketOrderExtended::class,
        ];

        foreach ($events as $eventClass) {
            $event = new $eventClass($booking);

            $this->assertInstanceOf(ShouldDispatchAfterCommit::class, $event);
            $this->assertSame('private-ticketing.orders', $event->broadcastOn()->name);
            $this->assertSame(class_basename($eventClass), $event->broadcastAs());
            $this->assertSame(
                ['id', 'booking_number', 'status', 'visit_date', 'total_amount', 'created_at'],
                array_keys($event->broadcastWith()),
            );

            $json = (string) json_encode($event->broadcastWith());

            foreach (['Budi Santoso', '081234567890', 'budi@example.test', 'access_token', 'customer_name'] as $needle) {
                $this->assertStringNotContainsString($needle, $json);
            }
        }
    }

    public function test_only_active_back_office_users_may_join_the_channel(): void
    {
        $channel = new TicketingOrderChannel;

        $this->assertTrue($channel->join(User::factory()->admin()->create()));
        $this->assertTrue($channel->join(User::factory()->petugas()->create()));
        $this->assertFalse($channel->join(User::factory()->admin()->inactive()->create()));
        $this->assertFalse($channel->join(User::factory()->petugas()->inactive()->create()));
    }

    public function test_admin_can_authorize_the_private_channel_endpoint(): void
    {
        $this->useReverbBroadcaster();

        $this->actingAs(User::factory()->admin()->create())
            ->post('/broadcasting/auth', [
                'socket_id' => '1234.5678',
                'channel_name' => 'private-ticketing.orders',
            ])
            ->assertOk()
            ->assertJsonStructure(['auth']);

        $this->actingAs(User::factory()->petugas()->create())
            ->post('/broadcasting/auth', [
                'socket_id' => '1234.5678',
                'channel_name' => 'private-ticketing.orders',
            ])
            ->assertOk()
            ->assertJsonStructure(['auth']);
    }

    public function test_guests_and_inactive_users_cannot_authorize_the_channel(): void
    {
        $this->useReverbBroadcaster();

        $payload = [
            'socket_id' => '1234.5678',
            'channel_name' => 'private-ticketing.orders',
        ];

        $this->post('/broadcasting/auth', $payload)->assertForbidden();

        $this->actingAs(User::factory()->admin()->inactive()->create())
            ->post('/broadcasting/auth', $payload)
            ->assertForbidden();
    }

    public function test_pending_table_shows_orders_created_elsewhere(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $component = Livewire::test(PendingActionsTable::class)
            ->assertCountTableRecords(0);

        $booking = $this->createBooking();

        $component->dispatch('echo-private:ticketing.orders,TicketOrderCreated')
            ->assertCanSeeTableRecords([$booking]);
    }

    public function test_pending_table_drops_rows_after_an_external_verification(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $booking = $this->createBooking();

        $component = Livewire::test(PendingActionsTable::class)
            ->assertCanSeeTableRecords([$booking]);

        app(PaymentVerificationService::class)->verify(
            $booking,
            User::factory()->admin()->create(),
            $booking->total_amount,
            'REF-BROADCAST-2',
        );

        $component->dispatch('echo-private:ticketing.orders,TicketPaymentConfirmed')
            ->assertCanNotSeeTableRecords([$booking]);
    }

    public function test_repeated_events_never_duplicate_rows(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->createBooking();
        $this->createBooking();

        Livewire::test(PendingActionsTable::class)
            ->dispatch('echo-private:ticketing.orders,TicketOrderCreated')
            ->dispatch('echo-private:ticketing.orders,TicketOrderCreated')
            ->assertCountTableRecords(2);
    }

    public function test_resync_picks_up_orders_missed_while_disconnected(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $component = Livewire::test(PendingActionsTable::class);

        $booking = $this->createBooking();

        $component->dispatch('ticketing-orders-synced')
            ->assertCanSeeTableRecords([$booking]);
    }

    public function test_bookings_list_shows_orders_created_elsewhere(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $component = Livewire::test(ListBookings::class)
            ->assertCountTableRecords(0);

        $booking = $this->createBooking();

        $component->dispatch('echo-private:ticketing.orders,TicketOrderCreated')
            ->assertCanSeeTableRecords([$booking]);
    }

    public function test_bookings_list_never_duplicates_rows_on_repeated_events(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $booking = $this->createBooking();

        Livewire::test(ListBookings::class)
            ->dispatch('echo-private:ticketing.orders,TicketOrderCreated')
            ->dispatch('echo-private:ticketing.orders,TicketOrderCreated')
            ->dispatch('ticketing-orders-synced')
            ->assertCountTableRecords(1)
            ->assertCanSeeTableRecords([$booking]);
    }

    public function test_bookings_list_resyncs_orders_missed_while_disconnected(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $component = Livewire::test(ListBookings::class);

        $booking = $this->createBooking();

        $component->dispatch('ticketing-orders-synced')
            ->assertCanSeeTableRecords([$booking]);
    }

    public function test_booking_overview_stats_refresh_after_an_external_verification(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $booking = $this->createBooking();

        $component = Livewire::test(BookingOverview::class)
            ->assertDontSee('Rp25.000');

        app(PaymentVerificationService::class)->verify(
            $booking,
            User::factory()->admin()->create(),
            $booking->total_amount,
            'REF-BROADCAST-3',
        );

        $component->dispatch('echo-private:ticketing.orders,TicketPaymentConfirmed')
            ->assertSee('Rp25.000');
    }

    public function test_admin_panel_bootstraps_echo_and_the_resync_hook(): void
    {
        config(['filament.broadcasting.echo' => [
            'broadcaster' => 'reverb',
            'key' => 'test-key',
            'wsHost' => 'localhost',
            'wsPort' => 8080,
            'wssPort' => 443,
            'forceTLS' => false,
            'enabledTransports' => ['ws', 'wss'],
            'authEndpoint' => '/broadcasting/auth',
            'namespace' => '',
            'disableStats' => true,
        ]]);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('EchoFactory', false)
            ->assertSee('authEndpoint', false)
            ->assertSee('ticketing-orders-synced', false);
    }

    public function test_admin_panel_stays_usable_without_broadcasting_configuration(): void
    {
        config(['filament.broadcasting.echo' => null]);

        // The widgets are rendered eagerly, so their Livewire listener names
        // (including 'ticketing-orders-synced') are part of the initial HTML.
        // What must be absent is Echo itself plus our resync hook script.
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertDontSee('EchoFactory', false)
            ->assertDontSee('bindConnection', false)
            ->assertSee('Perlu tindakan');
    }

    private function createBooking(?Product $product = null): Booking
    {
        $product ??= Product::factory()->create(['price' => 25000]);

        return app(BookingService::class)->create($product, [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.test',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'quantity' => 1,
        ])['booking'];
    }

    private function useReverbBroadcaster(): void
    {
        config([
            'broadcasting.default' => 'reverb',
            'broadcasting.connections.reverb.key' => 'test-key',
            'broadcasting.connections.reverb.secret' => 'test-secret',
            'broadcasting.connections.reverb.app_id' => 'test-app',
        ]);

        // The app boots with the null broadcaster during tests, so channel
        // callbacks were registered on that driver instance. Register them
        // again on the reverb driver the endpoint is about to resolve.
        Broadcast::channel('ticketing.orders', TicketingOrderChannel::class);
    }
}
