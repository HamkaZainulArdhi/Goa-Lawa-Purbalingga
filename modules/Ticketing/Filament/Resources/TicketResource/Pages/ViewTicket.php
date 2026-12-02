<?php

namespace Modules\Ticketing\Filament\Resources\TicketResource\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Modules\Ticketing\Filament\Resources\BookingResource;
use Modules\Ticketing\Filament\Resources\TicketResource;
use Modules\Ticketing\Models\Ticket;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewBooking')
                ->label('Lihat pesanan')
                ->icon(Heroicon::ShoppingBag)
                ->url(fn (Ticket $record): string => BookingResource::getUrl('view', ['record' => $record->booking_id])),
        ];
    }
}
