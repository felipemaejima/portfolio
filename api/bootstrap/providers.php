<?php

use App\Modules\Auth\Providers\AuthServiceProvider;
use App\Modules\Project\Providers\ProjectServiceProvider;
use App\Providers\AppServiceProvider;
use App\Support\Storage\StorageServiceProvider;

return [
    AppServiceProvider::class,
    StorageServiceProvider::class,
    AuthServiceProvider::class,
    ProjectServiceProvider::class,
];
