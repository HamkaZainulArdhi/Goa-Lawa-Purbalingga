<?php

namespace Modules\Blog;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;

class BlogServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'blog');

        // Load CSS
        $this->publishes([
            __DIR__.'/dist/blog.min.css' => public_path('modules/blog/blog.min.css'),
        ], 'blog-assets');
        
        // Register Filament Resources and Pages
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\Blog\Filament\Resources\PostResource::class
                ]);
            });
        }
    }
}