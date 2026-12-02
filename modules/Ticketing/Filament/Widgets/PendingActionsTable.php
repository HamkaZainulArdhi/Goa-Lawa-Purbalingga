<?php

namespace Modules\Ticketing\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Concerns\RefreshesOnBookingOrders;
use Modules\Ticketing\Filament\Resources\BookingResource;
use Modules\Ticketing\Models\Booking;

class PendingActionsTable extends TableWidget
{
    use RefreshesOnBookingOrders;

    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function flushBookingOrderCaches(): void
    {
        $this->flushCachedTableRecords();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Perlu tindakan')
            ->query(
                Booking::query()
                    ->where('status', BookingStatus::PENDING)
                    ->orderBy('payment_due_at')
                    ->limit(5),
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('booking_number')
                    ->label('Nomor pesanan')
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->label('Pemesan')
                    ->description(fn (Booking $record): string => $record->customer_phone),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.')),

                TextColumn::make('payment_due_at')
                    ->label('Batas bayar')
                    ->dateTime('d M Y H:i')
                    ->color(fn (Booking $record): string => $record->payment_due_at?->isPast() ? 'danger' : 'warning')
                    ->description(fn (Booking $record): string => $record->payment_due_at?->diffForHumans() ?? '-'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since(),
            ])
            ->recordUrl(fn (Booking $record): string => BookingResource::getUrl('view', ['record' => $record]))
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat semua pesanan')
                    ->url(BookingResource::getUrl('index')),
            ])
            ->emptyStateHeading('Tidak ada pesanan menunggu')
            ->emptyStateDescription('Semua pesanan sudah ditindaklanjuti.');
    }
}
