<?php

namespace Modules\Ticketing\Filament\Resources\TicketResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Filament\Resources\BookingResource;
use Modules\Ticketing\Models\Ticket;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferFilters(false)
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('Nomor tiket')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('booking.booking_number')
                    ->label('Pesanan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('booking.customer_name')
                    ->label('Pemesan')
                    ->searchable(),

                TextColumn::make('bookingItem.product_name')
                    ->label('Produk')
                    ->limit(30),

                TextColumn::make('visit_date')
                    ->label('Kunjungan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (TicketStatus $state): string => $state->label())
                    ->color(fn (TicketStatus $state): string => $state->color())
                    ->sortable(),

                TextColumn::make('checkIn.checked_in_at')
                    ->label('Check-in')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Belum check-in')
                    ->sortable(),

                TextColumn::make('issued_at')
                    ->label('Diterbitkan')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(TicketStatus::options()),

                SelectFilter::make('booking_id')
                    ->label('Pesanan')
                    ->relationship('booking', 'booking_number')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('viewBooking')
                    ->label('Lihat pesanan')
                    ->icon(Heroicon::ShoppingBag)
                    ->color('gray')
                    ->url(fn (Ticket $record): string => BookingResource::getUrl('view', ['record' => $record->booking_id])),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
