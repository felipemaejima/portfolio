<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Auth\Requests\UpdateProfileRequest;
use App\Modules\Auth\Resources\ProfileResource;
use App\Modules\Auth\Resources\UserResource;
use App\Modules\Auth\Services\Contracts\ProfileService;

class ProfileController extends Controller
{
    public function __construct(private readonly ProfileService $service)
    {
    }

    public function show(): ProfileResource
    {
        return new ProfileResource($this->service->publicProfile());
    }

    public function update(UpdateProfileRequest $request): UserResource
    {
        /** @var User $user */
        $user = $request->user();

        $this->authorize('update', $user);

        return new UserResource($this->service->update($user, $request->validated()));
    }
}
