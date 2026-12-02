<?php

namespace Modules\Ticketing\Filament\Actions;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;
use Modules\Ticketing\Enums\BookingStatus;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Services\BookingService;

class ExtendBookingAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'extendBooking';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label('Perpanjang')
            ->icon(Heroicon::Clock)
            ->color('warning')
            ->modalHeading('Perpanjang batas pembayaran')
            ->modalDescription('Pesanan yang kedaluwarsa harus diperpanjang sebelum pembayaran dapat diverifikasi.')
            ->modalSubmitActionLabel('Perpanjang')
            ->visible(fn (Booking $record): bool => in_array($record->status, [BookingStatus::PENDING, BookingStatus::EXPIRED], true)
                && (auth()->user()?->can('extend', $record) ?? false))
            ->schema([
                TextInput::make('minutes')
                    ->label('Tambahan waktu (menit)')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->maxValue(1440)
                    ->default(fn (): int => (int) config('ticketing.payment_window_minutes', 15)),
            ])
            ->action(function (Booking $record, array $data): void {
                $admin = auth()->user();

                if (! $admin instanceof User) {
                    return;
                }

                try {
                    app(BookingService::class)->extend($record, $admin, (int) $data['minutes']);
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Gagal memperpanjang')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();

                    $this->halt();
                }

                Notification::make()
                    ->title('Pesanan diperpanjang')
                    ->body('Batas pembayaran diperbarui.')
                    ->success()
                    ->send();
            });
    }
}
