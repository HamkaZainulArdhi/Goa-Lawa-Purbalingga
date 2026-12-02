<?php

namespace Modules\Ticketing\Filament\Resources\BookingResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Ticketing\Filament\Actions\CancelBookingAction;
use Modules\Ticketing\Filament\Actions\DownloadBookingPdfAction;
use Modules\Ticketing\Filament\Actions\ExtendBookingAction;
use Modules\Ticketing\Filament\Actions\VerifyPaymentAction;
use Modules\Ticketing\Filament\Resources\BookingResource;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            VerifyPaymentAction::make(),
            ExtendBookingAction::make(),
            CancelBookingAction::make(),
            DownloadBookingPdfAction::make(),
        ];
    }
}
