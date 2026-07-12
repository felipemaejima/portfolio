<?php

namespace App\Modules\Experience\Providers;

use App\Modules\Experience\Models\Experience;
use App\Modules\Experience\Policies\ExperiencePolicy;
use App\Modules\Experience\Services\Contracts\ExperienceService;
use App\Modules\Experience\Services\EloquentExperienceService;
use App\Support\Modules\ModuleServiceProvider;

class ExperienceServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ExperienceService::class => EloquentExperienceService::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        Experience::class => ExperiencePolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
