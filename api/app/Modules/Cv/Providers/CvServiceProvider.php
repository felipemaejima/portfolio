<?php

namespace App\Modules\Cv\Providers;

use App\Modules\Cv\Services\Contracts\CvGenerator;
use App\Modules\Cv\Services\DompdfCvGenerator;
use App\Support\Modules\ModuleServiceProvider;

class CvServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        CvGenerator::class => DompdfCvGenerator::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
