<?php

namespace App\Modules\Auth\Enums;

/**
 * The requester's role over a resource (global §5). Only the single admin holds
 * ADMIN; everyone else (including unauthenticated visitors) is USER. The value
 * is a UI hint — the real lock is the Policy revalidated on every write.
 */
enum Role: string
{
    case Admin = 'admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::User => 'Usuário',
        };
    }
}
