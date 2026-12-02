<?php

namespace Modules\Ticketing\Filament\Resources\TicketResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Ticketing\Filament\Resources\TicketResource;

class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
