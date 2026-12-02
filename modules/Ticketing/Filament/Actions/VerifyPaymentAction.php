<?php

namespace Modules\Ticketing\Filament\Actions;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Services\PaymentVerificationService;

class VerifyPaymentAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'verifyPayment';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label('Verifikasi')
            ->icon(Heroicon::CheckBadge)
            ->color('success')
            ->modalHeading('Verifikasi pembayaran')
            ->modalDescription(fn (Booking $record): string => 'Total tagihan Rp'.number_format($record->total_amount, 0, ',', '.').'. Nominal harus sama persis.')
            ->modalSubmitActionLabel('Verifikasi & terbitkan tiket')
            ->visible(fn (Booking $record): bool => $record->isPending()
                && (auth()->user()?->can('verify', $record) ?? false))
            ->schema([
                TextInput::make('amount')
                    ->label('Nominal diterima')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->default(fn (Booking $record): int => $record->total_amount),

                TextInput::make('bank_reference')
                    ->label('Referensi bank / mutasi')
                    ->required()
                    ->maxLength(100)
                    ->helperText('Referensi harus unik dan belum pernah dipakai.'),

                Textarea::make('notes')
                    ->label('Catatan (opsional)')
                    ->rows(2)
                    ->maxLength(1000),
            ])
            ->action(function (Booking $record, array $data): void {
                $admin = auth()->user();

                if (! $admin instanceof User) {
                    return;
                }

                try {
                    $tickets = app(PaymentVerificationService::class)->verify(
                        $record,
                        $admin,
                        (int) $data['amount'],
                        (string) $data['bank_reference'],
                        filled($data['notes'] ?? null) ? (string) $data['notes'] : null,
                    );
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Verifikasi gagal')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();

                    $this->halt();
                }

                Notification::make()
                    ->title('Pembayaran terverifikasi')
                    ->body($tickets->count().' tiket berhasil diterbitkan.')
                    ->success()
                    ->send();
            });
    }
}
