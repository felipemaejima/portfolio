<?php

namespace App\Modules\Auth\Providers;

use App\Models\User;
use App\Modules\Auth\Policies\UserPolicy;
use App\Modules\Auth\Services\Contracts\AuthService;
use App\Modules\Auth\Services\Contracts\ProfileService;
use App\Modules\Auth\Services\EloquentProfileService;
use App\Modules\Auth\Services\SanctumAuthService;
use App\Support\Modules\ModuleServiceProvider;

class AuthServiceProvider extends ModuleServiceProvider
{
    /**
     * Interface → implementation bindings, auto-registered by the framework.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        AuthService::class => SanctumAuthService::class,
        ProfileService::class => EloquentProfileService::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        User::class => UserPolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__ . '/../routes.php';
    }
}
