<?php

namespace Modules\Ticketing\Filament\Resources\BookingResource\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Enums\PaymentStatus;
use Modules\Ticketing\Enums\TicketStatus;
use Modules\Ticketing\Models\Ticket;

class BookingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan pesanan')
                    ->schema([
                        TextEntry::make('booking_number')
                            ->label('Nomor pesanan')
                            ->copyable(),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (BookingStatus $state): string => $state->label())
                            ->color(fn (BookingStatus $state): string => $state->color()),

                        TextEntry::make('visit_date')
                            ->label('Tanggal kunjungan')
                            ->date('d F Y'),

                        TextEntry::make('total_amount')
                            ->label('Total tagihan')
                            ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.')),

                        TextEntry::make('payment_due_at')
                            ->label('Batas pembayaran')
                            ->dateTime('d F Y H:i'),

                        TextEntry::make('paid_at')
                            ->label('Dibayar pada')
                            ->dateTime('d F Y H:i')
                            ->placeholder('Belum dibayar'),

                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d F Y H:i'),

                        TextEntry::make('cancelled_at')
                            ->label('Dibatalkan pada')
                            ->dateTime('d F Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Data pemesan')
                    ->schema([
                        TextEntry::make('customer_name')
                            ->label('Nama'),

                        TextEntry::make('customer_phone')
                            ->label('Nomor kontak')
                            ->copyable(),

                        TextEntry::make('customer_email')
                            ->label('Email')
                            ->placeholder('-'),

                        TextEntry::make('notes')
                            ->label('Catatan')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Pembayaran')
                    ->schema([
                        TextEntry::make('latestPayment.status')
                            ->label('Status pembayaran')
                            ->badge()
                            ->formatStateUsing(fn (?PaymentStatus $state): string => $state?->label() ?? '-')
                            ->color(fn (?PaymentStatus $state): string => $state?->color() ?? 'gray')
                            ->placeholder('-'),

                        TextEntry::make('latestPayment.amount')
                            ->label('Nominal')
                            ->formatStateUsing(fn (?int $state): string => $state === null ? '-' : 'Rp'.number_format($state, 0, ',', '.')),

                        TextEntry::make('latestPayment.bank_reference')
                            ->label('Referensi bank')
                            ->copyable()
                            ->placeholder('-'),

                        TextEntry::make('latestPayment.verifiedBy.name')
                            ->label('Diverifikasi oleh')
                            ->placeholder('-'),

                        TextEntry::make('latestPayment.verified_at')
                            ->label('Diverifikasi pada')
                            ->dateTime('d F Y H:i')
                            ->placeholder('-'),

                        TextEntry::make('latestPayment.expires_at')
                            ->label('Pembayaran berlaku sampai')
                            ->dateTime('d F Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Item pesanan')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('product_name')
                                    ->label('Produk'),

                                TextEntry::make('quantity')
                                    ->label('Jumlah'),

                                TextEntry::make('unit_price')
                                    ->label('Harga satuan')
                                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.')),

                                TextEntry::make('subtotal')
                                    ->label('Subtotal')
                                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.')),
                            ])
                            ->columns(4),
                    ])
                    ->columnSpanFull(),

                Section::make('Tiket digital')
                    ->schema([
                        RepeatableEntry::make('tickets')
                            ->hiddenLabel()
                            ->schema([
                                ImageEntry::make('qr_code')
                                    ->label('QR')
                                    ->getStateUsing(fn (Ticket $record): ?string => $record->qrDataUri())
                                    ->imageHeight(110)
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
                                    ->label('Urutan'),

                                TextEntry::make('checkIn.checked_in_at')
                                    ->label('Check-in')
                                    ->dateTime('d F Y H:i')
                                    ->placeholder('Belum check-in'),
                            ])
                            ->columns(3),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
