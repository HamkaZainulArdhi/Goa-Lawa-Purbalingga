<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->sidebarCollapsibleOnDesktop()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->spa()
            ->colors([
                'primary' => Color::Amber,
            ])
             ->navigationGroups([
                'Ticketing',
                'Blog',
                'Pengaturan',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->discoverResources(in: base_path('modules/Blog/Filament/Resources'), for: 'Modules\Blog\Filament\Resources')
            ->discoverPages(in: base_path('modules/Blog/Filament/Pages'), for: 'Modules\Blog\Filament\Pages')
            ->discoverResources(in: base_path('modules/Ticketing/Filament/Resources'), for: 'Modules\Ticketing\Filament\Resources')
            ->discoverPages(in: base_path('modules/Ticketing/Filament/Pages'), for: 'Modules\Ticketing\Filament\Pages')
            ->discoverWidgets(in: base_path('modules/Ticketing/Filament/Widgets'), for: 'Modules\Ticketing\Filament\Widgets')
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): View => view('filament.hooks.ticketing-echo'),
            );
    }
}
