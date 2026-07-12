<?php

namespace App\Modules\Contact\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Contact\Models\ContactLink;
use App\Modules\Contact\Requests\StoreContactLinkRequest;
use App\Modules\Contact\Requests\UpdateContactLinkRequest;
use App\Modules\Contact\Resources\ContactLinkResource;
use App\Modules\Contact\Services\Contracts\ContactLinkService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ContactLinkController extends Controller
{
    public function __construct(private readonly ContactLinkService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return ContactLinkResource::collection($this->service->list());
    }

    public function store(StoreContactLinkRequest $request): JsonResponse
    {
        $this->authorize('create', ContactLink::class);

        return ContactLinkResource::make($this->service->create($request->validated()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateContactLinkRequest $request, ContactLink $contactLink): ContactLinkResource
    {
        $this->authorize('update', $contactLink);

        return new ContactLinkResource($this->service->update($contactLink, $request->validated()));
    }

    public function destroy(ContactLink $contactLink): Response
    {
        $this->authorize('delete', $contactLink);

        $this->service->delete($contactLink);

        return response()->noContent();
    }
}
