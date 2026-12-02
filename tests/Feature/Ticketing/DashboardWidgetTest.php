<?php

namespace Tests\Feature\Ticketing;

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Filament\Resources\BookingResource\Widgets\BookingOverview;
use Modules\Ticketing\Filament\Widgets\OperationalStats;
use Modules\Ticketing\Filament\Widgets\PendingActionsTable;
use Modules\Ticketing\Filament\Widgets\RevenueStats;
use Modules\Ticketing\Filament\Widgets\SalesTrendChart;
use Modules\Ticketing\Filament\Widgets\TopProductsChart;
use Modules\Ticketing\Filament\Widgets\UpcomingVisitsTable;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\BookingItem;
use Modules\Ticketing\Models\CheckIn;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Services\BookingService;
use Modules\Ticketing\Services\TicketIssuanceService;
use ReflectionMethod;
use Tests\TestCase;

class DashboardWidgetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');

        Storage::fake('local');
    }

    public function test_revenue_stats_summarize_paid_bookings(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::factory()->create(['price' => 25000]);

        $today = $this->createBooking($product);
        $today->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now('Asia/Jakarta'),
        ]);

        $older = $this->createBooking($product);
        $older->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now('Asia/Jakarta')->subDays(10),
        ]);

        $this->createBooking($product);

        Livewire::test(RevenueStats::class)
            ->assertOk()
            ->assertSee('Pendapatan 30 hari')
            ->assertSee('Rp50.000')
            ->assertSee('Rp25.000')
            ->assertSee('2 pesanan lunas (30 hari)');
    }

    public function test_revenue_widgets_are_admin_only(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->assertTrue(RevenueStats::canView());
        $this->assertTrue(SalesTrendChart::canView());
        $this->assertTrue(TopProductsChart::canView());

        $this->actingAs(User::factory()->petugas()->create());

        $this->assertFalse(RevenueStats::canView());
        $this->assertFalse(SalesTrendChart::canView());
        $this->assertFalse(TopProductsChart::canView());

        $this->assertTrue(OperationalStats::canView());
        $this->assertTrue(PendingActionsTable::canView());
        $this->assertTrue(UpcomingVisitsTable::canView());
    }

    public function test_operational_stats_reflect_today_activity(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $product = Product::factory()->create(['price' => 25000]);
        $booking = $this->createBooking($product);
        $booking->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        $ticket = app(TicketIssuanceService::class)->issue($booking)->firstOrFail();

        CheckIn::create([
            'ticket_id' => $ticket->id,
            'checked_in_by' => $admin->id,
            'checked_in_at' => now('Asia/Jakarta'),
        ]);

        $ticket->update(['status' => TicketStatus::USED]);

        $this->createBooking($product);

        Livewire::test(OperationalStats::class)
            ->assertOk()
            ->assertSee('Menunggu verifikasi')
            ->assertSee('100% kehadiran')
            ->assertSee('Tiket terbit hari ini');
    }

    public function test_pending_actions_table_lists_unpaid_bookings(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::factory()->create();

        $pending = $this->createBooking($product);

        $paid = $this->createBooking($product);
        $paid->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        Livewire::test(PendingActionsTable::class)
            ->assertCanSeeTableRecords([$pending])
            ->assertCanNotSeeTableRecords([$paid]);
    }

    public function test_upcoming_visits_table_limits_to_next_seven_days(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::factory()->create();

        $upcoming = $this->createBooking($product);
        $upcoming->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
        ]);

        $past = $this->createBooking($product);
        $past->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
            'visit_date' => now('Asia/Jakarta')->subDay()->toDateString(),
        ]);

        $far = $this->createBooking($product);
        $far->update([
            'status' => BookingStatus::PAID,
            'paid_at' => now(),
            'visit_date' => now('Asia/Jakarta')->addDays(10)->toDateString(),
        ]);

        Livewire::test(UpcomingVisitsTable::class)
            ->assertCanSeeTableRecords([$upcoming])
            ->assertCanNotSeeTableRecords([$past, $far]);
    }

    public function test_sales_trend_chart_builds_thirty_day_series(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $data = (new ReflectionMethod(SalesTrendChart::class, 'getData'))->invoke(new SalesTrendChart);

        $this->assertCount(30, $data['labels']);
        $this->assertCount(2, $data['datasets']);
        $this->assertCount(30, $data['datasets'][0]['data']);
        $this->assertCount(30, $data['datasets'][1]['data']);
    }

    public function test_chart_widgets_render_for_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(SalesTrendChart::class)
            ->assertOk()
            ->assertSee('Tren penjualan 30 hari');

        Livewire::test(TopProductsChart::class)
            ->assertOk()
            ->assertSee('Pendapatan per produk');
    }

    public function test_top_products_chart_groups_paid_items(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $booking = Booking::factory()->paid()->create();

        BookingItem::factory()->create([
            'booking_id' => $booking->id,
            'product_name' => 'Tiket Masuk Dewasa',
            'quantity' => 2,
            'unit_price' => 25000,
            'subtotal' => 50000,
        ]);

        $data = (new ReflectionMethod(TopProductsChart::class, 'getData'))->invoke(new TopProductsChart);

        $this->assertContains('Tiket Masuk Dewasa', $data['labels']);
        $this->assertSame([50000], $data['datasets'][0]['data']);
    }

    public function test_dashboard_hides_revenue_widgets_from_petugas(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(Dashboard::class)
            ->assertOk()
            ->assertSeeLivewire(RevenueStats::class)
            ->assertSeeLivewire(OperationalStats::class)
            ->assertSeeLivewire(SalesTrendChart::class)
            ->assertSeeLivewire(TopProductsChart::class);

        $this->actingAs(User::factory()->petugas()->create());

        Livewire::test(Dashboard::class)
            ->assertOk()
            ->assertDontSeeLivewire(RevenueStats::class)
            ->assertDontSeeLivewire(SalesTrendChart::class)
            ->assertDontSeeLivewire(TopProductsChart::class)
            ->assertSeeLivewire(OperationalStats::class)
            ->assertSeeLivewire(PendingActionsTable::class)
            ->assertSeeLivewire(UpcomingVisitsTable::class);
    }

    public function test_ticketing_widgets_render_eagerly_without_polling(): void
    {
        foreach ([
            RevenueStats::class,
            OperationalStats::class,
            SalesTrendChart::class,
            TopProductsChart::class,
            PendingActionsTable::class,
            UpcomingVisitsTable::class,
            BookingOverview::class,
        ] as $widget) {
            $this->assertFalse($widget::isLazy(), "{$widget} should render eagerly.");
        }

        $interval = (new ReflectionMethod(OperationalStats::class, 'getPollingInterval'))
            ->invoke(new OperationalStats);

        $this->assertNull($interval);
    }

    public function test_dashboard_and_bookings_pages_render_widget_content_on_first_load(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin')
            ->assertOk()
            ->assertDontSee('fi-loading-section', false)
            ->assertSee('Perlu tindakan')
            ->assertSee('Kunjungan 7 hari ke depan')
            ->assertSee('Tren penjualan 30 hari')
            ->assertSee('Pendapatan per produk');

        $this->get('/admin/bookings')
            ->assertOk()
            ->assertDontSee('fi-loading-section', false)
            ->assertSee('Total pesanan');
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
