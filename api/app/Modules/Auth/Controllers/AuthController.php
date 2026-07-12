<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Auth\Requests\LoginRequest;
use App\Modules\Auth\Resources\UserResource;
use App\Modules\Auth\Services\Contracts\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        return $this->tokenResponse($this->auth->login(
            $request->validated('email'),
            $request->validated('password'),
        ));
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function logout(Request $request): Response
    {
        $this->auth->logout($request->user());

        return response()->noContent();
    }

    public function refresh(Request $request): JsonResponse
    {
        return $this->tokenResponse($this->auth->refresh($request->user()));
    }

    /**
     * Serialize the user and attach the plain-text token to the response body.
     *
     * @param  array{user: User, token: string}  $result
     */
    private function tokenResponse(array $result): JsonResponse
    {
        return UserResource::make($result['user'])
            ->additional(['token' => $result['token']])
            ->response();
    }
}
