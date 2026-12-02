<?php

namespace Modules\Ticketing\Filament\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\CheckIn;
use Modules\Ticketing\Models\Ticket;

class OperationalStats extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    /**
     * Booking metrics update through the realtime order events, so the widget
     * does not need to poll the database.
     */
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $timezone = 'Asia/Jakarta';
        $today = now($timezone)->toDateString();

        $pending = Booking::query()
            ->where('status', BookingStatus::PENDING)
            ->count();

        $pendingValue = (int) Booking::query()
            ->where('status', BookingStatus::PENDING)
            ->sum('total_amount');

        $validToday = Ticket::query()
            ->whereDate('visit_date', $today)
            ->whereIn('status', [TicketStatus::ACTIVE, TicketStatus::USED])
            ->whereHas('booking', fn (Builder $query): Builder => $query->where('status', BookingStatus::PAID))
            ->count();

        $checkInsToday = CheckIn::query()
            ->whereDate('checked_in_at', $today)
            ->count();

        $attendance = $validToday > 0
            ? round(($checkInsToday / $validToday) * 100, 1)
            : null;

        $issuedToday = Ticket::query()
            ->whereDate('issued_at', $today)
            ->count();

        return [
            Stat::make('Menunggu verifikasi', number_format($pending, 0, ',', '.'))
                ->description($pending > 0
                    ? 'Rp'.number_format($pendingValue, 0, ',', '.').' tertunda'
                    : 'Tidak ada antrean')
                ->descriptionIcon(Heroicon::Clock)
                ->color($pending > 0 ? 'warning' : 'success'),

            Stat::make('Kunjungan hari ini', number_format($validToday, 0, ',', '.'))
                ->description('Tiket berlaku hari ini')
                ->descriptionIcon(Heroicon::CalendarDays)
                ->color('info'),

            Stat::make('Check-in hari ini', number_format($checkInsToday, 0, ',', '.'))
                ->description($attendance === null
                    ? 'Belum ada tiket hari ini'
                    : $this->formatPercent($attendance).' kehadiran')
                ->descriptionIcon(Heroicon::QrCode)
                ->color('success'),

            Stat::make('Tiket terbit hari ini', number_format($issuedToday, 0, ',', '.'))
                ->description('Tiket digital baru')
                ->descriptionIcon(Heroicon::Ticket)
                ->color('primary'),
        ];
    }

    private function formatPercent(float $value): string
    {
        $decimals = $value == floor($value) ? 0 : 1;

        return number_format($value, $decimals, ',', '.').'%';
    }
}
