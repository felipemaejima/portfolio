<?php

namespace App\Modules\Education\Providers;

use App\Modules\Education\Models\Education;
use App\Modules\Education\Policies\EducationPolicy;
use App\Modules\Education\Services\Contracts\EducationService;
use App\Modules\Education\Services\EloquentEducationService;
use App\Support\Modules\ModuleServiceProvider;

class EducationServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        EducationService::class => EloquentEducationService::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        Education::class => EducationPolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
