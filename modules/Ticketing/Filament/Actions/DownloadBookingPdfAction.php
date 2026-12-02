<?php

namespace Modules\Ticketing\Filament\Actions;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Services\TicketPdfService;

class DownloadBookingPdfAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'downloadBookingPdf';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label('Unduh PDF')
            ->icon(Heroicon::ArrowDownTray)
            ->color('gray')
            ->visible(fn (Booking $record): bool => $record->isPaid() && $record->tickets()->exists())
            ->action(fn (Booking $record) => app(TicketPdfService::class)
                ->make($record)
                ->download('tiket-'.$record->booking_number.'.pdf'));
    }
}
