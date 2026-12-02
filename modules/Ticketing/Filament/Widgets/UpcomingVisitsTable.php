<?php

namespace Modules\Ticketing\Filament\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Resources\BookingResource;
use Modules\Ticketing\Models\Booking;

class UpcomingVisitsTable extends TableWidget
{
    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $timezone = 'Asia/Jakarta';
        $from = now($timezone)->toDateString();
        $until = now($timezone)->addDays(7)->toDateString();

        return $table
            ->heading('Kunjungan 7 hari ke depan')
            ->query(
                Booking::query()
                    ->where('status', BookingStatus::PAID)
                    ->whereBetween('visit_date', [$from, $until])
                    ->with('items')
                    ->withSum('items', 'quantity')
                    ->orderBy('visit_date')
                    ->limit(5),
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('visit_date')
                    ->label('Tanggal')
                    ->date('d M Y'),

                TextColumn::make('customer_name')
                    ->label('Pemesan'),

                TextColumn::make('items_sum_quantity')
                    ->label('Tiket')
                    ->badge()
                    ->color('info'),

                TextColumn::make('items.product_name')
                    ->label('Produk')
                    ->listWithLineBreaks()
                    ->limitList(2),
            ])
            ->recordUrl(fn (Booking $record): string => BookingResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Belum ada kunjungan mendatang')
            ->emptyStateDescription('Kunjungan 7 hari ke depan akan tampil di sini.');
    }
}
