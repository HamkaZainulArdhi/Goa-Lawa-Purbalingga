<?php

namespace Modules\Ticketing\Filament\Resources;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Modules\Ticketing\Filament\Resources\TicketResource\Pages\ListTickets;
use Modules\Ticketing\Filament\Resources\TicketResource\Pages\ViewTicket;
use Modules\Ticketing\Filament\Resources\TicketResource\Schemas\TicketInfolist;
use Modules\Ticketing\Filament\Resources\TicketResource\Tables\TicketsTable;
use Modules\Ticketing\Models\Ticket;
use UnitEnum;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::QrCode;

    protected static string|UnitEnum|null $navigationGroup = 'Ticketing';

    protected static ?string $navigationLabel = 'Tiket';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'ticket_number';

    public static function infolist(Schema $schema): Schema
    {
        return TicketInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TicketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTickets::route('/'),
            'view' => ViewTicket::route('/{record}'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['ticket_number', 'booking.booking_number', 'booking.customer_name'];
    }
}
