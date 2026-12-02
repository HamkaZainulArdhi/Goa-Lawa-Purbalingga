<?php

namespace Modules\Ticketing;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Modules\Ticketing\Models\Booking;
use Modules\Ticketing\Models\Product;
use Modules\Ticketing\Models\Ticket;
use Modules\Ticketing\Policies\BookingPolicy;
use Modules\Ticketing\Policies\ProductPolicy;
use Modules\Ticketing\Policies\TicketPolicy;
use Modules\Ticketing\Policies\UserPolicy;

class TicketingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/resources/views', 'ticketing');
        $this->loadRoutesFrom(__DIR__.'/routes/web.php');

        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        RateLimiter::for('ticketing-bookings', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('ticketing-checkin', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->getAuthIdentifier() ?: $request->ip());
        });
    }
}
