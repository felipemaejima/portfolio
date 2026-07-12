<?php

namespace App\Modules\Project\Providers;

use App\Modules\Project\Models\Project;
use App\Modules\Project\Policies\ProjectPolicy;
use App\Modules\Project\Services\Contracts\ProjectService;
use App\Modules\Project\Services\EloquentProjectService;
use App\Support\Modules\ModuleServiceProvider;

class ProjectServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ProjectService::class => EloquentProjectService::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        Project::class => ProjectPolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
