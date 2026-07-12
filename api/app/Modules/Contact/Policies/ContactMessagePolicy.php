<?php

namespace App\Modules\Contact\Policies;

use App\Models\User;

class ContactMessagePolicy
{
    /**
     * Only the admin may read the received messages (global AD-6).
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
