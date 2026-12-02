<?php

namespace Modules\Ticketing\Filament\Resources\ProductResource\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Modules\Ticketing\Enums\ProductType;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi produk')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama produk')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $state, Set $set): void {
                                $set('slug', Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(170)
                            ->unique(ignoreRecord: true)
                            ->helperText('Dipakai di alamat halaman detail produk.'),

                        Select::make('type')
                            ->label('Jenis')
                            ->options(ProductType::options())
                            ->default(ProductType::TICKET->value)
                            ->required()
                            ->native(false),

                        TextInput::make('price')
                            ->label('Harga')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->helperText('Gunakan bilangan bulat rupiah, tanpa titik atau desimal.'),

                        TextInput::make('sort_order')
                            ->label('Urutan tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('is_active')
                            ->label('Aktif di katalog')
                            ->default(true),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull(),

                        Textarea::make('terms')
                            ->label('Ketentuan')
                            ->rows(4)
                            ->columnSpanFull(),

                        FileUpload::make('image')
                            ->label('Gambar produk')
                            ->image()
                            ->directory('ticketing/products')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
