<?php

namespace Modules\Ticketing\Filament\Widgets;

use Carbon\Carbon;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Models\Booking;

class RevenueStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $timezone = 'Asia/Jakarta';
        $now = now($timezone);
        $periodStart = $now->copy()->subDays(29)->startOfDay();
        $previousStart = $periodStart->copy()->subDays(30);

        $current = $this->totalsBetween($periodStart, $now);
        $previous = $this->totalsBetween($previousStart, $periodStart->copy()->subSecond());
        $today = $this->totalsBetween($now->copy()->startOfDay(), $now);
        $yesterday = $this->totalsBetween(
            $now->copy()->subDay()->startOfDay(),
            $now->copy()->subDay()->endOfDay(),
        );

        $allTimeRevenue = (int) Booking::query()
            ->where('status', BookingStatus::PAID)
            ->sum('total_amount');

        $average = $current['orders'] > 0
            ? (int) round($current['revenue'] / $current['orders'])
            : 0;

        return [
            Stat::make('Pendapatan 30 hari', $this->rupiah($current['revenue']))
                ->description('Total keseluruhan '.$this->rupiah($allTimeRevenue))
                ->descriptionIcon(Heroicon::Banknotes)
                ->chart($this->dailyRevenueSeries($periodStart))
                ->chartColor('success'),

            Stat::make('Pendapatan hari ini', $this->rupiah($today['revenue']))
                ->description($this->percentChange($today['revenue'], $yesterday['revenue'], 'kemarin'))
                ->descriptionIcon($today['revenue'] >= $yesterday['revenue'] ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->descriptionColor($today['revenue'] >= $yesterday['revenue'] ? 'success' : 'danger')
                ->chart($this->dailyRevenueSeries($now->copy()->subDays(6)->startOfDay(), 7))
                ->chartColor('success'),

            Stat::make('Rata-rata nilai pesanan', $this->rupiah($average))
                ->description($current['orders'].' pesanan lunas (30 hari)')
                ->descriptionIcon(Heroicon::Calculator)
                ->color('info'),

            Stat::make('Pesanan lunas', number_format($current['orders'], 0, ',', '.'))
                ->description($this->percentChange($current['orders'], $previous['orders'], '30 hari sebelumnya'))
                ->descriptionIcon(Heroicon::ShoppingBag)
                ->descriptionColor($current['orders'] >= $previous['orders'] ? 'success' : 'danger'),
        ];
    }

    /**
     * @return array{orders: int, revenue: int}
     */
    private function totalsBetween(Carbon $from, Carbon $to): array
    {
        $row = Booking::query()
            ->where('status', BookingStatus::PAID)
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw('COUNT(*) as orders, COALESCE(SUM(total_amount), 0) as revenue')
            ->first();

        return [
            'orders' => (int) ($row->orders ?? 0),
            'revenue' => (int) ($row->revenue ?? 0),
        ];
    }

    /**
     * @return array<int, int>
     */
    private function dailyRevenueSeries(Carbon $from, int $days = 30): array
    {
        $revenue = DB::table('bookings')
            ->where('status', BookingStatus::PAID->value)
            ->where('paid_at', '>=', $from)
            ->selectRaw('DATE(paid_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $series = [];

        for ($day = 0; $day < $days; $day++) {
            $date = $from->copy()->addDays($day)->toDateString();
            $series[] = (int) ($revenue[$date] ?? 0);
        }

        return $series;
    }

    private function percentChange(int $current, int $previous, string $comparison): string
    {
        if ($previous === 0) {
            return $current > 0 ? 'Naik dari 0' : 'Belum ada data';
        }

        $delta = (($current - $previous) / $previous) * 100;

        return ($delta >= 0 ? '+' : '').number_format($delta, 1, ',', '.').'% vs '.$comparison;
    }

    private function rupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}
