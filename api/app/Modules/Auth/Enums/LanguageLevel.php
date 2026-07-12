<?php

namespace App\Modules\Auth\Enums;

/**
 * Proficiency level of a spoken language in the admin's profile (api spec §5).
 * The API exposes the English case value; the PT label is presentation-only.
 */
enum LanguageLevel: string
{
    case Basic = 'BASIC';
    case Intermediate = 'INTERMEDIATE';
    case Advanced = 'ADVANCED';
    case Fluent = 'FLUENT';
    case Native = 'NATIVE';

    public function label(): string
    {
        return match ($this) {
            self::Basic => 'Básico',
            self::Intermediate => 'Intermediário',
            self::Advanced => 'Avançado',
            self::Fluent => 'Fluente',
            self::Native => 'Nativo',
        };
    }
}
