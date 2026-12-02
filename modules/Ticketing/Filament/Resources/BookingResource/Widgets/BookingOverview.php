<?php

namespace Modules\Ticketing\Filament\Resources\BookingResource\Widgets;

use Carbon\Carbon;
use Closure;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Concerns\RefreshesOnBookingOrders;

class BookingOverview extends StatsOverviewWidget
{
    use RefreshesOnBookingOrders;

    protected static bool $isDiscovered = false;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    /**
     * The stats are cached per request, so clear them to recompute on render.
     */
    protected function flushBookingOrderCaches(): void
    {
        $this->cachedStats = null;
    }

    protected function getStats(): array
    {
        $timezone = 'Asia/Jakarta';
        $since = now($timezone)->subDays(6)->startOfDay();

        $statusCounts = DB::table('bookings')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $statusCounts->sum();
        $pending = (int) ($statusCounts[BookingStatus::PENDING->value] ?? 0);

        $average = (int) round((float) DB::table('bookings')
            ->where('status', BookingStatus::PAID->value)
            ->avg('total_amount'));

        return [
            Stat::make('Total pesanan', number_format($total, 0, ',', '.'))
                ->description('Semua pesanan')
                ->descriptionIcon(Heroicon::ShoppingBag)
                ->chart($this->dailyOrderSeries($since))
                ->chartColor('primary'),

            Stat::make('Menunggu pembayaran', number_format($pending, 0, ',', '.'))
                ->description('Belum dibayar / diverifikasi')
                ->descriptionIcon(Heroicon::Clock)
                ->color($pending > 0 ? 'warning' : 'success')
                ->chart($this->dailyOrderSeries($since, BookingStatus::PENDING))
                ->chartColor('warning'),

            Stat::make('Rata-rata nilai pesanan', 'Rp'.number_format($average, 0, ',', '.'))
                ->description('Dari pesanan lunas')
                ->descriptionIcon(Heroicon::Banknotes)
                ->color('success')
                ->chart($this->dailyAverageSeries($since))
                ->chartColor('success'),
        ];
    }

    /**
     * @return array<int, int>
     */
    private function dailyOrderSeries(Carbon $since, ?BookingStatus $status = null): array
    {
        $counts = DB::table('bookings')
            ->when(
                $status,
                fn ($query, BookingStatus $status) => $query->where('status', $status->value),
            )
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return $this->fillDays($since, fn (string $date): int => (int) ($counts[$date] ?? 0));
    }

    /**
     * @return array<int, int>
     */
    private function dailyAverageSeries(Carbon $since): array
    {
        $averages = DB::table('bookings')
            ->where('status', BookingStatus::PAID->value)
            ->where('paid_at', '>=', $since)
            ->selectRaw('DATE(paid_at) as day, avg(total_amount) as average')
            ->groupBy('day')
            ->pluck('average', 'day');

        return $this->fillDays(
            $since,
            fn (string $date): int => (int) round((float) ($averages[$date] ?? 0)),
        );
    }

    /**
     * @param  Closure(string): int  $value
     * @return array<int, int>
     */
    private function fillDays(Carbon $since, Closure $value): array
    {
        $series = [];

        for ($day = 0; $day < 7; $day++) {
            $date = $since->copy()->addDays($day)->toDateString();
            $series[] = $value($date);
        }

        return $series;
    }
}
