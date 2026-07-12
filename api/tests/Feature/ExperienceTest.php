<?php

use App\Models\User;
use App\Modules\Experience\Models\Experience;

function experienceAdminToken(): string
{
    return User::factory()->admin()->create()->createToken('auth')->plainTextToken;
}

it('lists experiences newest first', function () {
    $older = Experience::factory()->create(['start_date' => '2018-01-01']);
    $newer = Experience::factory()->create(['start_date' => '2023-06-01']);

    $ids = collect($this->getJson('/api/v1/experiences')->assertOk()->json('data'))->pluck('id');

    expect($ids->first())->toBe($newer->id)
        ->and($ids->last())->toBe($older->id);
});

it('requires admin to write experiences', function () {
    $this->postJson('/api/v1/experiences', [])->assertUnauthorized();

    $token = User::factory()->create()->createToken('auth')->plainTextToken;
    $this->withToken($token)->postJson('/api/v1/experiences', [
        'role' => 'Dev', 'company_name' => 'Acme', 'activities' => 'x', 'start_date' => '2020-01-01',
    ])->assertForbidden();
});

it('validates experience input', function () {
    $token = experienceAdminToken();

    $this->withToken($token)->postJson('/api/v1/experiences', [
        'start_date' => '2020-05-01',
        'end_date' => '2019-01-01',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['role', 'company_name', 'activities', 'end_date']);
});

it('rejects an end_date before the existing start_date on update', function () {
    $token = experienceAdminToken();
    $experience = Experience::factory()->create(['start_date' => '2022-01-01', 'end_date' => null]);

    $this->withToken($token)->putJson("/api/v1/experiences/{$experience->id}", ['end_date' => '2020-01-01'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('end_date');
});

it('lets the admin CRUD an experience', function () {
    $token = experienceAdminToken();

    $id = $this->withToken($token)->postJson('/api/v1/experiences', [
        'role' => 'Backend Developer',
        'company_name' => 'Acme',
        'activities' => 'Construção de APIs',
        'start_date' => '2022-03-01',
    ])->assertCreated()->assertJsonPath('data.end_date', null)->json('data.id');

    $this->withToken($token)->putJson("/api/v1/experiences/{$id}", ['end_date' => '2024-01-01'])
        ->assertOk()
        ->assertJsonPath('data.end_date', '2024-01-01');

    $this->withToken($token)->deleteJson("/api/v1/experiences/{$id}")->assertNoContent();

    expect(Experience::find($id))->toBeNull();
});
