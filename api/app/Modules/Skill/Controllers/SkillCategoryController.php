<?php

namespace App\Modules\Skill\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Skill\Models\SkillCategory;
use App\Modules\Skill\Requests\StoreSkillCategoryRequest;
use App\Modules\Skill\Requests\UpdateSkillCategoryRequest;
use App\Modules\Skill\Resources\SkillCategoryResource;
use App\Modules\Skill\Services\Contracts\SkillService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SkillCategoryController extends Controller
{
    public function __construct(private readonly SkillService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return SkillCategoryResource::collection($this->service->listCategories());
    }

    public function store(StoreSkillCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', SkillCategory::class);

        $category = $this->service->createCategory($request->validated());

        return SkillCategoryResource::make($category->load('skills'))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateSkillCategoryRequest $request, SkillCategory $skillCategory): SkillCategoryResource
    {
        $this->authorize('update', $skillCategory);

        $category = $this->service->updateCategory($skillCategory, $request->validated());

        return new SkillCategoryResource($category->load('skills'));
    }

    public function destroy(SkillCategory $skillCategory): Response
    {
        $this->authorize('delete', $skillCategory);

        $this->service->deleteCategory($skillCategory);

        return response()->noContent();
    }
}
