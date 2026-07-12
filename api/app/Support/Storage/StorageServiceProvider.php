<?php

namespace App\Support\Storage;

use App\Support\Storage\Contracts\MediaStorage;
use App\Support\Storage\Http\MediaController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StorageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MediaStorage::class, fn () => new DiskMediaStorage(
            config('media.disk'),
            (int) config('media.url_ttl'),
        ));
    }

    public function boot(): void
    {
        Route::middleware('signed')
            ->prefix('api/v1')
            ->get('media/{path}', MediaController::class)
            ->where('path', '.*')
            ->name('media.show');
    }
}
