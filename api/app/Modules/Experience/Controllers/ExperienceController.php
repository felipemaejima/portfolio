<?php

namespace App\Modules\Experience\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Experience\Models\Experience;
use App\Modules\Experience\Requests\StoreExperienceRequest;
use App\Modules\Experience\Requests\UpdateExperienceRequest;
use App\Modules\Experience\Resources\ExperienceResource;
use App\Modules\Experience\Services\Contracts\ExperienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ExperienceController extends Controller
{
    public function __construct(private readonly ExperienceService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return ExperienceResource::collection($this->service->list());
    }

    public function store(StoreExperienceRequest $request): JsonResponse
    {
        $this->authorize('create', Experience::class);

        return ExperienceResource::make($this->service->create($request->validated()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateExperienceRequest $request, Experience $experience): ExperienceResource
    {
        $this->authorize('update', $experience);

        return new ExperienceResource($this->service->update($experience, $request->validated()));
    }

    public function destroy(Experience $experience): Response
    {
        $this->authorize('delete', $experience);

        $this->service->delete($experience);

        return response()->noContent();
    }
}
