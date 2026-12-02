<?php

namespace Modules\Ticketing\Filament\Pages;

use App\Models\User;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Modules\Ticketing\Models\CheckIn;
use Modules\Ticketing\Services\CheckInService;
use UnitEnum;

class CheckInScanner extends Page
{
    protected string $view = 'ticketing::filament.pages.check-in-scanner';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::QrCode;

    protected static ?string $slug = 'check-in';

    protected static ?string $navigationLabel = 'Check-in Tiket';

    protected static string|UnitEnum|null $navigationGroup = 'Ticketing';

    protected static ?int $navigationSort = 4;

    public string $token = '';

    /**
     * @var array{success: bool, code: string, message: string, ticket: array<string, mixed>|null}|null
     */
    public ?array $result = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && ($user->isAdmin() || $user->isPetugas());
    }

    public function checkIn(CheckInService $service): void
    {
        $this->validate([
            'token' => ['required', 'string', 'max:255'],
        ], [
            'token.required' => 'Token tiket wajib diisi.',
        ]);

        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $result = $service->validate(
            $this->token,
            $user,
            request()->ip(),
            request()->userAgent(),
        );

        $this->result = $result->toArray();

        if ($result->success) {
            Notification::make()
                ->title('Check-in berhasil')
                ->body('Tiket '.$result->ticket?->ticket_number.' sudah dipakai.')
                ->success()
                ->send();

            $this->token = '';

            return;
        }

        Notification::make()
            ->title('Check-in gagal')
            ->body($result->message)
            ->danger()
            ->send();
    }

    public function resetResult(): void
    {
        $this->result = null;
        $this->token = '';
    }

    public function getRecentCheckInsProperty()
    {
        return CheckIn::query()
            ->with(['ticket.booking', 'ticket.bookingItem', 'checkedInBy'])
            ->whereDate('checked_in_at', now('Asia/Jakarta')->toDateString())
            ->latest('checked_in_at')
            ->limit(10)
            ->get();
    }
}
