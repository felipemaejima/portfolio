<?php

namespace App\Modules\Service\Providers;

use App\Modules\Service\Models\Service;
use App\Modules\Service\Policies\ServicePolicy;
use App\Modules\Service\Services\Contracts\ServiceCatalog;
use App\Modules\Service\Services\EloquentServiceCatalog;
use App\Support\Modules\ModuleServiceProvider;

class ServiceServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ServiceCatalog::class => EloquentServiceCatalog::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        Service::class => ServicePolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
