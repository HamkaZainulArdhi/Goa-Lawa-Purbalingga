<?php

namespace Modules\Ticketing\Enums;

enum ProductType: string
{
    case TICKET = 'ticket';
    case PACKAGE = 'package';

    public function label(): string
    {
        return match ($this) {
            self::TICKET => 'Tiket',
            self::PACKAGE => 'Paket',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::TICKET => 'info',
            self::PACKAGE => 'warning',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
