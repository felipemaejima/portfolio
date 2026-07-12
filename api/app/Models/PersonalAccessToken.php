<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

/**
 * Sanctum's token model overridden to use a UUID primary key, keeping the
 * "UUID everywhere, no auto-increment" convention (api spec §0) consistent
 * across every table — including the framework-managed token table.
 */
class PersonalAccessToken extends SanctumPersonalAccessToken
{
    use HasUuids;
}
