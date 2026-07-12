<?php

namespace App\Modules\Cv\Services\Contracts;

/**
 * Generates the CV PDF from the current application data and stores it,
 * returning the storage path. The concrete library (dompdf) lives behind this
 * port and can be swapped without touching the endpoint (api spec §5, Fase 8).
 */
interface CvGenerator
{
    public function generate(): string;
}
