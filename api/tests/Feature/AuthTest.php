<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('logs in with valid credentials and returns a token', function () {
    $user = User::factory()->admin()->create();

    $response = $this->postJson('/api/v1/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['data' => ['id', 'name', 'email', 'role'], 'token'])
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonPath('data.role', 'admin');

    expect($response->json('token'))->toBeString()->not->toBeEmpty();
});

it('rejects invalid credentials with 422', function () {
    $user = User::factory()->admin()->create();

    $this->postJson('/api/v1/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

it('requires authentication for me', function () {
    $this->getJson('/api/v1/me')->assertUnauthorized();
});

it('returns the authenticated user and role via me', function () {
    $user = User::factory()->admin()->create();
    $token = $user->createToken('auth')->plainTextToken;

    $this->withToken($token)->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonPath('data.role', 'admin');
});

it('logs out by revoking the current token', function () {
    $user = User::factory()->admin()->create();
    $token = $user->createToken('auth')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/logout')->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});

it('refreshes the token and invalidates the old one', function () {
    $user = User::factory()->admin()->create();
    $old = $user->createToken('auth')->plainTextToken;

    $new = $this->withToken($old)->postJson('/api/v1/refresh')
        ->assertOk()
        ->json('token');

    expect($new)->toBeString()->not->toBe($old)
        ->and($user->tokens()->count())->toBe(1); // rotation revoked the old token

    // forgetGuards() clears the guard's cached user so each request re-resolves
    // its token from scratch — in production each request is already isolated.
    Auth::forgetGuards();
    $this->withToken($old)->getJson('/api/v1/me')->assertUnauthorized();

    Auth::forgetGuards();
    $this->withToken($new)->getJson('/api/v1/me')->assertOk();
});
