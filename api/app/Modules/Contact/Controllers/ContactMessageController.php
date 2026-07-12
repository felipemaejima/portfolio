<?php

namespace App\Modules\Contact\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Contact\Models\ContactMessage;
use App\Modules\Contact\Requests\StoreContactMessageRequest;
use App\Modules\Contact\Resources\ContactMessageResource;
use App\Modules\Contact\Services\Contracts\ContactMessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContactMessageController extends Controller
{
    public function __construct(private readonly ContactMessageService $service) {}

    /**
     * Public — a visitor submits a message. It is persisted and enqueued (AD-7).
     */
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        $message = $this->service->send($request->validated());

        return ContactMessageResource::make($message)->response()->setStatusCode(201);
    }

    /**
     * Admin — read received messages.
     */
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', ContactMessage::class);

        return ContactMessageResource::collection($this->service->list());
    }
}
