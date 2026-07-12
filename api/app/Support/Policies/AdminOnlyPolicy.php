<?php

namespace App\Support\Policies;

use App\Models\User;

/**
 * Base policy for collections that only the admin may write (global AD-6).
 * Public reads need no gate; every write requires the admin role, revalidated
 * on each action. Modules extend this and register it for their model.
 */
abstract class AdminOnlyPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, mixed $model): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, mixed $model): bool
    {
        return $user->isAdmin();
    }
}
