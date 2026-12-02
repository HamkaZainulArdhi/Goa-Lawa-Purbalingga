<?php

namespace Modules\Ticketing\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Modules\Ticketing\Enums\BookingStatus;

class TopProductsChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Pendapatan per produk';

    protected ?string $description = 'Komposisi pendapatan 30 hari, top 5 produk.';

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $start = now('Asia/Jakarta')->subDays(29)->startOfDay();

        $products = DB::table('booking_items')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('bookings.status', BookingStatus::PAID->value)
            ->where('bookings.paid_at', '>=', $start)
            ->selectRaw('booking_items.product_name as product_name, SUM(booking_items.subtotal) as revenue')
            ->groupBy('booking_items.product_name')
            ->orderByDesc('revenue')
            ->get();

        $top = $products->take(5);
        $others = (int) $products->slice(5)->sum('revenue');

        $labels = $top->pluck('product_name')->all();
        $data = $top->pluck('revenue')->map(fn ($revenue): int => (int) $revenue)->all();

        if ($others > 0) {
            $labels[] = 'Lainnya';
            $data[] = $others;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan',
                    'data' => $data,
                    'backgroundColor' => [
                        '#10b981',
                        '#f59e0b',
                        '#3b82f6',
                        '#8b5cf6',
                        '#ef4444',
                        '#9ca3af',
                    ],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
