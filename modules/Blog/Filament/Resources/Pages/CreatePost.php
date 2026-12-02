<?php

namespace Modules\Blog\Filament\Resources\Pages;

use Modules\Blog\Filament\Resources\PostResource;   
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;
}
