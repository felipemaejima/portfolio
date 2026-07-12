<?php

namespace App\Support\Modules;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Base provider every domain module extends (api spec §2, "Registro de módulos").
 *
 * It centralizes the two conventions shared by all modules:
 *
 *  - Routes are loaded under the versioned `/api/v1` prefix with the `api`
 *    middleware group, applied here once so no module's `routes.php` repeats
 *    the prefix (api spec §5).
 *  - Policies are registered from the `$policies` map (global AD-6).
 *
 * Service bindings (interface → implementation, api spec §2 "Ports & Adapters")
 * use the framework-native `$bindings` / `$singletons` array properties, which
 * Laravel auto-registers. They must be `public` for the framework to read them:
 *
 *     public array $bindings = [ProjectService::class => EloquentProjectService::class];
 */
abstract class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Model → Policy map registered on boot.
     *
     * @var array<class-string, class-string>
     */
    protected array $policies = [];

    /**
     * Absolute path to the module's routes file, loaded under `/api/v1`.
     * Return null for modules that expose no HTTP routes.
     */
    protected function routes(): ?string
    {
        return null;
    }

    public function boot(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }

        if (($routes = $this->routes()) !== null) {
            $this->loadModuleRoutes($routes);
        }
    }

    /**
     * Register a module's routes under the versioned API prefix (global AD-3).
     */
    protected function loadModuleRoutes(string $path): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group($path);
    }
}
