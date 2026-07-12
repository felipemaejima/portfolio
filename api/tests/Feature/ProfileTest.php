<?php

use App\Models\User;

it('exposes the public profile without auth-sensitive fields', function () {
    $admin = User::factory()->admin()->withProfile()->create();

    $response = $this->getJson('/api/v1/profile')->assertOk();

    $response->assertJsonPath('data.name', $admin->name)
        ->assertJsonPath('data.role', 'user'); // unauthenticated requester

    $data = $response->json('data');
    expect($data)->not->toHaveKey('email')
        ->and($data)->not->toHaveKey('password')
        ->and($data['availability'])->toContain('CLT');
});

it('returns 404 when no admin profile exists', function () {
    $this->getJson('/api/v1/profile')->assertNotFound();
});

it('reports admin capability on the public profile for the admin', function () {
    $admin = User::factory()->admin()->create();
    $token = $admin->createToken('auth')->plainTextToken;

    $this->withToken($token)->getJson('/api/v1/profile')
        ->assertOk()
        ->assertJsonPath('data.role', 'admin');
});

it('requires authentication to update the profile', function () {
    $this->putJson('/api/v1/profile', ['name' => 'X'])->assertUnauthorized();
});

it('forbids non-admin users from updating the profile', function () {
    $user = User::factory()->create(); // role: user
    $token = $user->createToken('auth')->plainTextToken;

    $this->withToken($token)->putJson('/api/v1/profile', ['name' => 'X'])
        ->assertForbidden();
});

it('lets the admin update the profile', function () {
    $admin = User::factory()->admin()->create();
    $token = $admin->createToken('auth')->plainTextToken;

    $response = $this->withToken($token)->putJson('/api/v1/profile', [
        'description' => 'Sobre mim atualizado',
        'location' => ['city' => 'Rio', 'state' => 'RJ', 'country' => 'Brasil'],
        'availability' => ['CLT', 'PJ'],
        'work_modes' => ['REMOTE'],
        'languages' => [['language' => 'Inglês', 'level' => 'ADVANCED']],
    ])->assertOk();

    $response->assertJsonPath('data.description', 'Sobre mim atualizado')
        ->assertJsonPath('data.location.city', 'Rio')
        ->assertJsonPath('data.work_modes', ['REMOTE']);

    expect($admin->fresh()->availability->map(fn ($case) => $case->value)->all())
        ->toEqual(['CLT', 'PJ']);
});

it('validates profile input', function () {
    $admin = User::factory()->admin()->create();
    $token = $admin->createToken('auth')->plainTextToken;

    $this->withToken($token)->putJson('/api/v1/profile', [
        'availability' => ['INVALID'],
        'languages' => [['language' => 'X', 'level' => 'WRONG']],
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['availability.0', 'languages.0.level']);
});
