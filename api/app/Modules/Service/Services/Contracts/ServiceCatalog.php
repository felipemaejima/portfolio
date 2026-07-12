<?php

namespace App\Modules\Service\Services\Contracts;

use App\Modules\Service\Models\Service;
use Illuminate\Support\Collection;

/**
 * Named ServiceCatalog rather than "ServiceService" to avoid the awkward
 * doubling while keeping the port/adapter split.
 */
interface ServiceCatalog
{
    /**
     * @return Collection<int, Service>
     */
    public function list(): Collection;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Service;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Service $service, array $data): Service;

    public function delete(Service $service): void;
}
