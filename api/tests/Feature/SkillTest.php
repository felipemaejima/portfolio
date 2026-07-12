<?php

use App\Models\User;
use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Models\SkillCategory;

function skillAdminToken(): string
{
    return User::factory()->admin()->create()->createToken('auth')->plainTextToken;
}

it('lists categories with nested skills publicly', function () {
    $category = SkillCategory::factory()->create(['name' => 'Linguagens']);
    Skill::factory()->create(['category_id' => $category->id, 'name' => 'PHP']);
    Skill::factory()->create(['category_id' => $category->id, 'name' => 'JavaScript']);

    $response = $this->getJson('/api/v1/skill-categories')->assertOk();

    $response->assertJsonPath('data.0.name', 'Linguagens')
        ->assertJsonCount(2, 'data.0.skills')
        ->assertJsonPath('data.0.role', 'user');

    // skills ordered by name
    expect(collect($response->json('data.0.skills'))->pluck('name')->all())
        ->toEqual(['JavaScript', 'PHP']);
});

it('requires admin to create a category', function () {
    $this->postJson('/api/v1/skill-categories', ['name' => 'X'])->assertUnauthorized();

    $token = User::factory()->create()->createToken('auth')->plainTextToken;
    $this->withToken($token)->postJson('/api/v1/skill-categories', ['name' => 'X'])
        ->assertForbidden();
});

it('lets the admin CRUD a category', function () {
    $token = skillAdminToken();

    $id = $this->withToken($token)->postJson('/api/v1/skill-categories', ['name' => 'Bancos'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Bancos')
        ->json('data.id');

    $this->withToken($token)->putJson("/api/v1/skill-categories/{$id}", ['name' => 'Bancos de Dados'])
        ->assertOk()
        ->assertJsonPath('data.name', 'Bancos de Dados');

    $this->withToken($token)->deleteJson("/api/v1/skill-categories/{$id}")->assertNoContent();

    expect(SkillCategory::find($id))->toBeNull();
});

it('validates and creates skills under a category', function () {
    $token = skillAdminToken();
    $category = SkillCategory::factory()->create();

    $this->withToken($token)->postJson('/api/v1/skills', ['name' => 'PHP'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('category_id');

    $this->withToken($token)->postJson('/api/v1/skills', [
        'category_id' => $category->id,
        'name' => 'PHP',
    ])->assertCreated()->assertJsonPath('data.name', 'PHP');
});

it('cascades skill deletion when a category is removed', function () {
    $token = skillAdminToken();
    $category = SkillCategory::factory()->create();
    $skill = Skill::factory()->create(['category_id' => $category->id]);

    $this->withToken($token)->deleteJson("/api/v1/skill-categories/{$category->id}")
        ->assertNoContent();

    expect(Skill::find($skill->id))->toBeNull();
});
