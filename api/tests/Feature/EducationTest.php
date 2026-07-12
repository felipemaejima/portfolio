<?php

use App\Models\User;
use App\Modules\Education\Models\Education;

function educationAdminToken(): string
{
    return User::factory()->admin()->create()->createToken('auth')->plainTextToken;
}

it('lists education newest first', function () {
    $older = Education::factory()->create(['start_year' => 2008]);
    $newer = Education::factory()->create(['start_year' => 2019]);

    $ids = collect($this->getJson('/api/v1/education')->assertOk()->json('data'))->pluck('id');

    expect($ids->first())->toBe($newer->id)
        ->and($ids->last())->toBe($older->id);
});

it('requires admin to write education', function () {
    $this->postJson('/api/v1/education', [])->assertUnauthorized();

    $token = User::factory()->create()->createToken('auth')->plainTextToken;
    $this->withToken($token)->postJson('/api/v1/education', [
        'course_name' => 'CS', 'institution' => 'Uni', 'start_year' => 2015,
    ])->assertForbidden();
});

it('validates education input', function () {
    $token = educationAdminToken();

    $this->withToken($token)->postJson('/api/v1/education', [
        'start_year' => 2015,
        'end_year' => 2010,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['course_name', 'institution', 'end_year']);
});

it('rejects an end_year before the existing start_year on update', function () {
    $token = educationAdminToken();
    $education = Education::factory()->create(['start_year' => 2018, 'end_year' => null]);

    $this->withToken($token)->putJson("/api/v1/education/{$education->id}", ['end_year' => 2015])
        ->assertStatus(422)
        ->assertJsonValidationErrors('end_year');
});

it('lets the admin CRUD education', function () {
    $token = educationAdminToken();

    $id = $this->withToken($token)->postJson('/api/v1/education', [
        'course_name' => 'Ciência da Computação',
        'institution' => 'USP',
        'start_year' => 2016,
    ])->assertCreated()->assertJsonPath('data.end_year', null)->json('data.id');

    $this->withToken($token)->putJson("/api/v1/education/{$id}", ['end_year' => 2020])
        ->assertOk()
        ->assertJsonPath('data.end_year', 2020);

    $this->withToken($token)->deleteJson("/api/v1/education/{$id}")->assertNoContent();

    expect(Education::find($id))->toBeNull();
});
