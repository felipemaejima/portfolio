<?php

namespace App\Modules\Project\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Project\Models\Project;
use App\Modules\Project\Requests\StoreProjectRequest;
use App\Modules\Project\Requests\UpdateProjectRequest;
use App\Modules\Project\Resources\ProjectResource;
use App\Modules\Project\Services\Contracts\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return ProjectResource::collection($this->service->list());
    }

    public function show(string $slug): ProjectResource
    {
        return new ProjectResource($this->service->findBySlug($slug));
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $this->authorize('create', Project::class);

        $project = $this->service->create(
            Arr::except($request->validated(), ['images']),
            $request->file('images', []),
        );

        return ProjectResource::make($project)->response()->setStatusCode(201);
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $this->authorize('update', $project);

        $updated = $this->service->update(
            $project,
            Arr::except($request->validated(), ['images', 'removed_images']),
            $request->file('images', []),
            $request->validated('removed_images', []),
        );

        return new ProjectResource($updated);
    }

    public function destroy(Project $project): Response
    {
        $this->authorize('delete', $project);

        $this->service->delete($project);

        return response()->noContent();
    }
}
