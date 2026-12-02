<?php

namespace Modules\Ticketing\Policies;

use App\Models\User;
use Modules\Ticketing\Models\Ticket;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return false;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return false;
    }
}
