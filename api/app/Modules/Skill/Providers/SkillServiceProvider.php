<?php

namespace App\Modules\Skill\Providers;

use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Models\SkillCategory;
use App\Modules\Skill\Policies\SkillCategoryPolicy;
use App\Modules\Skill\Policies\SkillPolicy;
use App\Modules\Skill\Services\Contracts\SkillService;
use App\Modules\Skill\Services\EloquentSkillService;
use App\Support\Modules\ModuleServiceProvider;

class SkillServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        SkillService::class => EloquentSkillService::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        SkillCategory::class => SkillCategoryPolicy::class,
        Skill::class => SkillPolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
