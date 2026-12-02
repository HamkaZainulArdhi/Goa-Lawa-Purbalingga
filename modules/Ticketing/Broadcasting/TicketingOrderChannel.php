<?php

namespace Modules\Ticketing\Broadcasting;

use App\Models\User;

class TicketingOrderChannel
{
    /**
     * Only active back-office users may listen to ticketing order updates.
     */
    public function join(User $user): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isPetugas());
    }
}
