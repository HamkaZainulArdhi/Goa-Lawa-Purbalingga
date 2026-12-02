<?php

namespace Modules\Ticketing\Filament\Actions;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Services\BookingService;

class CancelBookingAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'cancelBooking';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label('Batalkan')
            ->icon(Heroicon::XCircle)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Batalkan pesanan?')
            ->modalDescription('Pesanan yang dibatalkan tidak dapat diaktifkan kembali.')
            ->modalSubmitActionLabel('Ya, batalkan')
            ->visible(fn (Booking $record): bool => in_array($record->status, [BookingStatus::PENDING, BookingStatus::EXPIRED], true)
                && (auth()->user()?->can('cancel', $record) ?? false))
            ->action(function (Booking $record): void {
                $admin = auth()->user();

                if (! $admin instanceof User) {
                    return;
                }

                try {
                    app(BookingService::class)->cancel($record, $admin);
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Gagal membatalkan')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();

                    $this->halt();
                }

                Notification::make()
                    ->title('Pesanan dibatalkan')
                    ->success()
                    ->send();
            });
    }
}
