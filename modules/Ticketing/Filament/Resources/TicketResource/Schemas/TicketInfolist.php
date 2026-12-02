<?php

namespace Modules\Ticketing\Filament\Resources\TicketResource\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\Ticket;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tiket')
                    ->schema([
                        ImageEntry::make('qr_code')
                            ->label('QR tiket')
                            ->getStateUsing(fn (Ticket $record): ?string => $record->qrDataUri())
                            ->imageHeight(200)
                            ->placeholder('QR belum tersedia'),

                        TextEntry::make('ticket_number')
                            ->label('Nomor tiket')
                            ->copyable(),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (TicketStatus $state): string => $state->label())
                            ->color(fn (TicketStatus $state): string => $state->color()),

                        TextEntry::make('visit_date')
                            ->label('Tanggal kunjungan')
                            ->date('d F Y'),

                        TextEntry::make('sequence')
                            ->label('Urutan tiket'),

                        TextEntry::make('issued_at')
                            ->label('Diterbitkan pada')
                            ->dateTime('d F Y H:i'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Pesanan')
                    ->schema([
                        TextEntry::make('booking.booking_number')
                            ->label('Nomor pesanan')
                            ->copyable(),

                        TextEntry::make('booking.customer_name')
                            ->label('Nama pemesan'),

                        TextEntry::make('booking.customer_phone')
                            ->label('Nomor kontak')
                            ->copyable(),

                        TextEntry::make('booking.status')
                            ->label('Status pesanan')
                            ->badge()
                            ->formatStateUsing(fn (BookingStatus $state): string => $state->label())
                            ->color(fn (BookingStatus $state): string => $state->color()),

                        TextEntry::make('bookingItem.product_name')
                            ->label('Produk'),

                        TextEntry::make('booking.notes')
                            ->label('Catatan')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Check-in')
                    ->schema([
                        TextEntry::make('checkIn.checked_in_at')
                            ->label('Waktu check-in')
                            ->dateTime('d F Y H:i')
                            ->placeholder('Belum check-in'),

                        TextEntry::make('checkIn.checkedInBy.name')
                            ->label('Petugas')
                            ->placeholder('-'),

                        TextEntry::make('checkIn.ip_address')
                            ->label('IP address')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
