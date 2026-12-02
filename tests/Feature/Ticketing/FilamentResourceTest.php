<?php

namespace Tests\Feature\Ticketing;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Pages\CheckInScanner;
use Modules\Ticketing\Filament\Resources\BookingResource\Pages\ListBookings;
use Modules\Ticketing\Filament\Resources\BookingResource\Pages\ViewBooking;
use Modules\Ticketing\Filament\Resources\BookingResource\Widgets\BookingOverview;
use Modules\Ticketing\Filament\Resources\ProductResource\Pages\CreateProduct;
use Modules\Ticketing\Filament\Resources\ProductResource\Pages\ListProducts;
use Modules\Ticketing\Filament\Resources\TicketResource\Pages\ListTickets;
use Modules\Ticketing\Filament\Resources\TicketResource\Pages\ViewTicket;
use Modules\Ticketing\Filament\Resources\UserResource;
use Modules\Ticketing\Filament\Resources\UserResource\Pages\CreateUser;
use Modules\Ticketing\Filament\Widgets\OperationalStats;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Services\BookingService;
use Modules\Ticketing\Services\TicketIssuanceService;
use Tests\TestCase;

class FilamentResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');

        Storage::fake('local');

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_can_open_the_product_list(): void
    {
        $product = Product::factory()->create();

        Livewire::test(ListProducts::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$product]);
    }

    public function test_admin_can_create_a_product(): void
    {
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Tiket Uji Coba',
                'slug' => 'tiket-uji-coba',
                'type' => 'ticket',
                'price' => 20000,
                'is_active' => true,
                'sort_order' => 5,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'slug' => 'tiket-uji-coba',
            'price' => 20000,
        ]);
    }

    public function test_admin_can_create_a_staff_account(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Petugas Baru',
                'email' => 'petugas-baru@goalawa.test',
                'role' => 'petugas',
                'is_active' => true,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $user = User::query()->where('email', 'petugas-baru@goalawa.test')->firstOrFail();

        $this->assertSame('Petugas Baru', $user->name);
        $this->assertTrue($user->isPetugas());
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_admin_can_open_the_booking_list_and_detail_page(): void
    {
        $product = Product::factory()->create();
        $booking = $this->createBooking($product);

        Livewire::test(ListBookings::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$booking]);

        Livewire::test(ViewBooking::class, ['record' => $booking->getRouteKey()])
            ->assertOk()
            ->assertSee($booking->booking_number);
    }

    public function test_booking_page_shows_overview_and_status_tabs(): void
    {
        $product = Product::factory()->create();

        $pending = $this->createBooking($product);
        $paid = $this->createBooking($product);
        $paid->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        Livewire::test(ListBookings::class)
            ->assertOk()
            ->assertSeeLivewire(BookingOverview::class)
            ->assertSee('Semua')
            ->assertSee('Kedaluwarsa')
            ->assertCanSeeTableRecords([$pending, $paid]);
    }

    public function test_booking_tabs_filter_the_table(): void
    {
        $product = Product::factory()->create();

        $pending = $this->createBooking($product);
        $paid = $this->createBooking($product);
        $paid->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        Livewire::test(ListBookings::class)
            ->set('activeTab', 'pending')
            ->assertCanSeeTableRecords([$pending])
            ->assertCanNotSeeTableRecords([$paid]);

        Livewire::test(ListBookings::class)
            ->set('activeTab', 'paid')
            ->assertCanSeeTableRecords([$paid])
            ->assertCanNotSeeTableRecords([$pending]);
    }

    public function test_booking_overview_widget_renders(): void
    {
        Livewire::test(BookingOverview::class)
            ->assertOk()
            ->assertSee('Total pesanan')
            ->assertSee('Rata-rata nilai pesanan');
    }

    public function test_admin_can_open_the_ticket_list_and_detail_page(): void
    {
        $product = Product::factory()->create();
        $booking = $this->createBooking($product);

        $booking->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        $ticket = app(TicketIssuanceService::class)->issue($booking)->firstOrFail();

        Livewire::test(ListTickets::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$ticket]);

        Livewire::test(ViewTicket::class, ['record' => $ticket->getRouteKey()])
            ->assertOk()
            ->assertSee($ticket->ticket_number);
    }

    public function test_check_in_page_can_be_opened_by_staff(): void
    {
        Livewire::test(CheckInScanner::class)
            ->assertOk()
            ->assertSee('Scan QR tiket');
    }

    public function test_dashboard_stats_widget_renders(): void
    {
        Livewire::test(OperationalStats::class)
            ->assertOk()
            ->assertSee('Menunggu verifikasi');
    }

    public function test_only_admin_can_manage_users(): void
    {
        $this->assertTrue(UserResource::canViewAny());

        $this->actingAs(User::factory()->petugas()->create());

        $this->assertFalse(UserResource::canViewAny());
    }

    private function createBooking(Product $product): Booking
    {
        return app(BookingService::class)->create($product, [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'quantity' => 1,
        ])['booking'];
    }
}
