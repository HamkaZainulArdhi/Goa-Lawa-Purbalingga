<?php

namespace Modules\Ticketing\Filament\Resources\BookingResource\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Actions\CancelBookingAction;
use Modules\Ticketing\Filament\Actions\DownloadBookingPdfAction;
use Modules\Ticketing\Filament\Actions\ExtendBookingAction;
use Modules\Ticketing\Filament\Actions\VerifyPaymentAction;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferFilters(false)
            ->columns([
                TextColumn::make('booking_number')
                    ->label('Nomor pesanan')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label('Pemesan')
                    ->searchable()
                    ->description(fn ($record): string => $record->customer_phone),

                TextColumn::make('visit_date')
                    ->label('Kunjungan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (BookingStatus $state): string => $state->label())
                    ->color(fn (BookingStatus $state): string => $state->color())
                    ->sortable(),

                TextColumn::make('payment_due_at')
                    ->label('Batas bayar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('paid_at')
                    ->label('Dibayar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('visit_date')
                    ->label('Tanggal kunjungan')
                    ->schema([
                        DatePicker::make('visit_date_from')
                            ->label('Dari tanggal'),

                        DatePicker::make('visit_date_until')
                            ->label('Sampai tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['visit_date_from'] ?? null),
                                fn (Builder $query, string $date): Builder => $query->whereDate('visit_date', '>=', $date),
                            )
                            ->when(
                                filled($data['visit_date_until'] ?? null),
                                fn (Builder $query, string $date): Builder => $query->whereDate('visit_date', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                VerifyPaymentAction::make(),
                ExtendBookingAction::make(),
                CancelBookingAction::make(),
                DownloadBookingPdfAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
