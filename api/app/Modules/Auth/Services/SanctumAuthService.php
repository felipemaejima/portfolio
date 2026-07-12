<?php

namespace App\Modules\Auth\Services;

use App\Models\User;
use App\Modules\Auth\Services\Contracts\AuthService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SanctumAuthService implements AuthService
{
    /**
     * Name given to issued tokens.
     */
    private const TOKEN_NAME = 'auth';

    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        return $this->issueToken($user);
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function refresh(User $user): array
    {
        $user->currentAccessToken()->delete();

        return $this->issueToken($user);
    }

    /**
     * @return array{user: User, token: string}
     */
    private function issueToken(User $user): array
    {
        return [
            'user' => $user,
            'token' => $user->createToken(self::TOKEN_NAME)->plainTextToken,
        ];
    }
}
