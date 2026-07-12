<?php

namespace App\Modules\Service\Services;

use App\Modules\Service\Models\Service;
use App\Modules\Service\Services\Contracts\ServiceCatalog;
use Illuminate\Support\Collection;

class EloquentServiceCatalog implements ServiceCatalog
{
    public function list(): Collection
    {
        return Service::ordered()->get();
    }

    public function create(array $data): Service
    {
        return Service::create($data);
    }

    public function update(Service $service, array $data): Service
    {
        $service->update($data);

        return $service;
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }
}
