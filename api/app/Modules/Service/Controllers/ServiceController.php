<?php

namespace App\Modules\Service\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Service\Models\Service;
use App\Modules\Service\Requests\StoreServiceRequest;
use App\Modules\Service\Requests\UpdateServiceRequest;
use App\Modules\Service\Resources\ServiceResource;
use App\Modules\Service\Services\Contracts\ServiceCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ServiceController extends Controller
{
    public function __construct(private readonly ServiceCatalog $catalog) {}

    public function index(): AnonymousResourceCollection
    {
        return ServiceResource::collection($this->catalog->list());
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $this->authorize('create', Service::class);

        return ServiceResource::make($this->catalog->create($request->validated()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateServiceRequest $request, Service $service): ServiceResource
    {
        $this->authorize('update', $service);

        return new ServiceResource($this->catalog->update($service, $request->validated()));
    }

    public function destroy(Service $service): Response
    {
        $this->authorize('delete', $service);

        $this->catalog->delete($service);

        return response()->noContent();
    }
}
