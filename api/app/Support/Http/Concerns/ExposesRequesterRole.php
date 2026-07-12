<?php

namespace App\Support\Http\Concerns;

use App\Modules\Auth\Enums\Role;
use Illuminate\Http\Request;

/**
 * Adds the requester's capability over a resource (global §5): "admin" for the
 * authenticated admin, "user" otherwise. It is a UI hint only — the real lock is
 * the Policy revalidated on every write. Resolved via the sanctum guard so it is
 * accurate even on public routes that carry a bearer token.
 */
trait ExposesRequesterRole
{
    protected function requesterRole(Request $request): string
    {
        return $request->user('sanctum')?->isAdmin()
            ? Role::Admin->value
            : Role::User->value;
    }
}
