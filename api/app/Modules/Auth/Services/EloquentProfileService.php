<?php

namespace App\Modules\Auth\Services;

use App\Models\User;
use App\Modules\Auth\Services\Contracts\ProfileService;

class EloquentProfileService implements ProfileService
{
    public function publicProfile(): User
    {
        return User::admin()->firstOrFail();
    }

    public function update(User $user, array $data): User
    {
        $user->fill($data)->save();

        return $user;
    }
}
