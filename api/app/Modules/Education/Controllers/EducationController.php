<?php

namespace App\Modules\Education\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Education\Models\Education;
use App\Modules\Education\Requests\StoreEducationRequest;
use App\Modules\Education\Requests\UpdateEducationRequest;
use App\Modules\Education\Resources\EducationResource;
use App\Modules\Education\Services\Contracts\EducationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class EducationController extends Controller
{
    public function __construct(private readonly EducationService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return EducationResource::collection($this->service->list());
    }

    public function store(StoreEducationRequest $request): JsonResponse
    {
        $this->authorize('create', Education::class);

        return EducationResource::make($this->service->create($request->validated()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateEducationRequest $request, Education $education): EducationResource
    {
        $this->authorize('update', $education);

        return new EducationResource($this->service->update($education, $request->validated()));
    }

    public function destroy(Education $education): Response
    {
        $this->authorize('delete', $education);

        $this->service->delete($education);

        return response()->noContent();
    }
}
