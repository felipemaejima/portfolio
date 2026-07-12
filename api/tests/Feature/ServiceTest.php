<?php

use App\Models\User;
use App\Modules\Service\Models\Service;

function serviceAdminToken(): string
{
    return User::factory()->admin()->create()->createToken('auth')->plainTextToken;
}

it('lists services publicly with a requester role hint', function () {
    Service::factory()->count(2)->create();

    $this->getJson('/api/v1/services')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.role', 'user');
});

it('requires admin to write services', function () {
    $this->postJson('/api/v1/services', [])->assertUnauthorized();

    $token = User::factory()->create()->createToken('auth')->plainTextToken;
    $this->withToken($token)->postJson('/api/v1/services', [
        'title' => 'X', 'description' => 'Y',
    ])->assertForbidden();
});

it('validates service input', function () {
    $token = serviceAdminToken();

    $this->withToken($token)->postJson('/api/v1/services', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'description']);
});

it('lets the admin CRUD a service', function () {
    $token = serviceAdminToken();

    $id = $this->withToken($token)->postJson('/api/v1/services', [
        'title' => 'Desenvolvimento de APIs',
        'description' => 'APIs REST em Laravel',
    ])->assertCreated()->assertJsonPath('data.role', 'admin')->json('data.id');

    $this->withToken($token)->putJson("/api/v1/services/{$id}", ['title' => 'APIs e Integrações'])
        ->assertOk()
        ->assertJsonPath('data.title', 'APIs e Integrações');

    $this->withToken($token)->deleteJson("/api/v1/services/{$id}")->assertNoContent();

    expect(Service::find($id))->toBeNull();
});
