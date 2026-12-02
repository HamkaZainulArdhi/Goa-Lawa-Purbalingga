<?php

namespace Modules\Ticketing\Filament\Resources\BookingResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Concerns\RefreshesOnBookingOrders;
use Modules\Ticketing\Filament\Resources\BookingResource;
use Modules\Ticketing\Filament\Resources\BookingResource\Widgets\BookingOverview;

class ListBookings extends ListRecords
{
    use RefreshesOnBookingOrders;

    protected static string $resource = BookingResource::class;

    /**
     * Re-read the table (and the tab badges, which are counted on render)
     * whenever an order changes elsewhere.
     */
    protected function flushBookingOrderCaches(): void
    {
        $this->flushCachedTableRecords();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            BookingOverview::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $counts = DB::table('bookings')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $count = fn (BookingStatus $status): int => (int) ($counts[$status->value] ?? 0);

        return [
            'all' => Tab::make('Semua')
                ->badge((int) $counts->sum()),

            'pending' => Tab::make('Menunggu')
                ->badge($count(BookingStatus::PENDING))
                ->badgeColor(BookingStatus::PENDING->color())
                ->query(fn (Builder $query): Builder => $query->where('status', BookingStatus::PENDING)),

            'paid' => Tab::make('Lunas')
                ->badge($count(BookingStatus::PAID))
                ->badgeColor(BookingStatus::PAID->color())
                ->query(fn (Builder $query): Builder => $query->where('status', BookingStatus::PAID)),

            'expired' => Tab::make('Kedaluwarsa')
                ->badge($count(BookingStatus::EXPIRED))
                ->badgeColor(BookingStatus::EXPIRED->color())
                ->query(fn (Builder $query): Builder => $query->where('status', BookingStatus::EXPIRED)),

            'cancelled' => Tab::make('Dibatalkan')
                ->badge($count(BookingStatus::CANCELLED))
                ->badgeColor(BookingStatus::CANCELLED->color())
                ->query(fn (Builder $query): Builder => $query->where('status', BookingStatus::CANCELLED)),

            'refunded' => Tab::make('Dikembalikan')
                ->badge($count(BookingStatus::REFUNDED))
                ->badgeColor(BookingStatus::REFUNDED->color())
                ->query(fn (Builder $query): Builder => $query->where('status', BookingStatus::REFUNDED)),
        ];
    }
}
