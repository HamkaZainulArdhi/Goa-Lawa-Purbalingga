<?php

namespace Modules\Ticketing\Filament\Concerns;

use Livewire\Attributes\On;

/**
 * Real-time booking order updates for back-office Livewire components.
 *
 * The broadcast payload is never rendered: it only signals that booking data
 * changed, and the component then re-reads the database. Duplicate or
 * out-of-order events therefore cannot duplicate rows in the UI.
 *
 * Components may override `flushBookingOrderCaches()` to drop their own
 * per-request caches (table records, stats, ...) before the next render.
 */
trait RefreshesOnBookingOrders
{
    #[On('echo-private:ticketing.orders,TicketOrderCreated')]
    #[On('echo-private:ticketing.orders,TicketPaymentConfirmed')]
    #[On('echo-private:ticketing.orders,TicketOrderCancelled')]
    #[On('echo-private:ticketing.orders,TicketOrderExpired')]
    #[On('echo-private:ticketing.orders,TicketOrderExtended')]
    #[On('ticketing-orders-synced')]
    public function refreshOnBookingOrders(): void
    {
        $this->flushBookingOrderCaches();
    }

    protected function flushBookingOrderCaches(): void
    {
        //
    }
}
