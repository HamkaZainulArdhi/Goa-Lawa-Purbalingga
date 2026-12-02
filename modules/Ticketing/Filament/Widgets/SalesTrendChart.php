<?php

namespace Modules\Ticketing\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Modules\Ticketing\Enums\BookingStatus;

class SalesTrendChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Tren penjualan 30 hari';

    protected ?string $description = 'Pendapatan harian dan jumlah pesanan lunas.';

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $start = now('Asia/Jakarta')->subDays(29)->startOfDay();

        $revenue = DB::table('bookings')
            ->where('status', BookingStatus::PAID->value)
            ->where('paid_at', '>=', $start)
            ->selectRaw('DATE(paid_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $orders = DB::table('bookings')
            ->where('status', BookingStatus::PAID->value)
            ->where('paid_at', '>=', $start)
            ->selectRaw('DATE(paid_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $revenueData = [];
        $ordersData = [];

        for ($day = 0; $day < 30; $day++) {
            $date = $start->copy()->addDays($day);
            $key = $date->toDateString();

            $labels[] = $date->translatedFormat('d M');
            $revenueData[] = (int) ($revenue[$key] ?? 0);
            $ordersData[] = (int) ($orders[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $revenueData,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Pesanan lunas',
                    'data' => $ordersData,
                    'type' => 'bar',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.35)',
                    'borderColor' => '#f59e0b',
                    'borderWidth' => 1,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'position' => 'left',
                    'ticks' => ['precision' => 0],
                ],
                'y1' => [
                    'position' => 'right',
                    'grid' => ['drawOnChartArea' => false],
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
