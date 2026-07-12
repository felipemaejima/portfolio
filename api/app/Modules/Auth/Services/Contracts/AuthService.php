<?php

namespace App\Modules\Auth\Services\Contracts;

use App\Models\User;
use Illuminate\Validation\ValidationException;

interface AuthService
{
    /**
     * Verify credentials and issue a fresh access token.
     *
     * @return array{user: User, token: string}
     *
     * @throws ValidationException when credentials are invalid
     */
    public function login(string $email, string $password): array;

    /**
     * Revoke the token used on the current request.
     */
    public function logout(User $user): void;

    /**
     * Revoke the current token and issue a new one (rotation).
     *
     * @return array{user: User, token: string}
     */
    public function refresh(User $user): array;
}
