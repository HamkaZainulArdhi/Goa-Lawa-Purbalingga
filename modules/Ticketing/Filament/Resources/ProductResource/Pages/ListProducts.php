<?php

namespace Modules\Ticketing\Filament\Resources\ProductResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Modules\Ticketing\Filament\Resources\ProductResource;
use Modules\Ticketing\Models\Product;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah produk')
                ->visible(fn (): bool => auth()->user()?->can('create', Product::class) ?? false),
        ];
    }
}
