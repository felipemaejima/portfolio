<?php

namespace App\Modules\Auth\Enums;

/**
 * Work arrangements the admin accepts (api spec §5). Multiple may apply; the API
 * exposes the English case value, the PT label is presentation-only.
 */
enum WorkMode: string
{
    case Remote = 'REMOTE';
    case Hybrid = 'HYBRID';
    case OnSite = 'ON_SITE';

    public function label(): string
    {
        return match ($this) {
            self::Remote => 'Remoto',
            self::Hybrid => 'Híbrido',
            self::OnSite => 'Presencial',
        };
    }
}
