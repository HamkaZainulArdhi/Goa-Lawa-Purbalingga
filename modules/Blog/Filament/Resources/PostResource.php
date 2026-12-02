<?php

namespace Modules\Blog\Filament\Resources;

use Modules\Blog\Filament\Resources\Pages\CreatePost;
use Modules\Blog\Filament\Resources\Pages\EditPost;
use Modules\Blog\Filament\Resources\Pages\ListPosts;
use Modules\Blog\Filament\Resources\Schemas\PostForm;
use Modules\Blog\Filament\Resources\Tables\PostsTable;
use Modules\Blog\Models\Post;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Newspaper;

    protected static string | UnitEnum | null $navigationGroup = 'Blog';

    protected static ?string $navigationLabel = 'CRUD Post';

    protected static ?string $recordTitleAttribute = 'posts';

    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
