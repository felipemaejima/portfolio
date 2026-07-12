<?php

namespace App\Modules\Auth\Services\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

interface ProfileService
{
    /**
     * The admin whose presentation fields make up the public "Sobre" section.
     *
     * @throws ModelNotFoundException<User> when no admin exists
     */
    public function publicProfile(): User;

    /**
     * Update the given user's presentation fields with validated data.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): User;
}
