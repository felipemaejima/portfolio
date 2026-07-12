<?php

use App\Modules\Auth\Providers\AuthServiceProvider;
use App\Modules\Contact\Providers\ContactServiceProvider;
use App\Modules\Cv\Providers\CvServiceProvider;
use App\Modules\Education\Providers\EducationServiceProvider;
use App\Modules\Experience\Providers\ExperienceServiceProvider;
use App\Modules\Project\Providers\ProjectServiceProvider;
use App\Modules\Service\Providers\ServiceServiceProvider;
use App\Modules\Skill\Providers\SkillServiceProvider;
use App\Providers\AppServiceProvider;
use App\Support\Storage\StorageServiceProvider;

return [
    AppServiceProvider::class,
    StorageServiceProvider::class,
    AuthServiceProvider::class,
    ProjectServiceProvider::class,
    SkillServiceProvider::class,
    ExperienceServiceProvider::class,
    EducationServiceProvider::class,
    ServiceServiceProvider::class,
    ContactServiceProvider::class,
    CvServiceProvider::class,
];
