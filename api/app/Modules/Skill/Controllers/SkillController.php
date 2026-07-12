<?php

namespace App\Modules\Skill\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Requests\StoreSkillRequest;
use App\Modules\Skill\Requests\UpdateSkillRequest;
use App\Modules\Skill\Resources\SkillResource;
use App\Modules\Skill\Services\Contracts\SkillService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class SkillController extends Controller
{
    public function __construct(private readonly SkillService $service) {}

    public function store(StoreSkillRequest $request): JsonResponse
    {
        $this->authorize('create', Skill::class);

        return SkillResource::make($this->service->createSkill($request->validated()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateSkillRequest $request, Skill $skill): SkillResource
    {
        $this->authorize('update', $skill);

        return new SkillResource($this->service->updateSkill($skill, $request->validated()));
    }

    public function destroy(Skill $skill): Response
    {
        $this->authorize('delete', $skill);

        $this->service->deleteSkill($skill);

        return response()->noContent();
    }
}
