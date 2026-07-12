<?php

namespace App\Modules\Auth\Enums;

/**
 * Contract types the admin is available for (api spec §5). Multiple may apply;
 * the API exposes the English case value, the PT label is presentation-only.
 */
enum Availability: string
{
    case CLT = 'CLT';
    case PJ = 'PJ';
    case Freelance = 'FREELANCE';
    case Contract = 'CONTRACT';

    public function label(): string
    {
        return match ($this) {
            self::CLT => 'CLT',
            self::PJ => 'PJ',
            self::Freelance => 'Freelance',
            self::Contract => 'Contrato',
        };
    }
}
