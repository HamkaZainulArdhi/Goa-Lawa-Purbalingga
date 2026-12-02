<?php

namespace Modules\Ticketing\Filament\Resources;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Filament\Resources\BookingResource\Pages\ListBookings;
use Modules\Ticketing\Filament\Resources\BookingResource\Pages\ViewBooking;
use Modules\Ticketing\Filament\Resources\BookingResource\Schemas\BookingInfolist;
use Modules\Ticketing\Filament\Resources\BookingResource\Tables\BookingsTable;
use Modules\Ticketing\Models\Booking;
use UnitEnum;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Ticketing';

    protected static ?string $navigationLabel = 'Pesanan';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'booking_number';

    public static function infolist(Schema $schema): Schema
    {
        return BookingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'view' => ViewBooking::route('/{record}'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['booking_number', 'customer_name', 'customer_phone'];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Booking::query()
            ->where('status', BookingStatus::PENDING)
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
