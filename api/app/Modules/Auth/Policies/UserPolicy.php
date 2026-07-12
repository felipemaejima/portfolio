<?php

namespace App\Modules\Auth\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Only the admin may edit the profile, and only their own (global AD-6).
     */
    public function update(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->is($target);
    }
}
