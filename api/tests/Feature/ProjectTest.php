<?php

use App\Models\User;
use App\Modules\Project\Models\Project;
use App\Modules\Project\Models\ProjectImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
});

function adminToken(): string
{
    return User::factory()->admin()->create()->createToken('auth')->plainTextToken;
}

it('lists projects newest first', function () {
    $older = Project::factory()->create(['created_at' => now()->subDay()]);
    $newer = Project::factory()->create(['created_at' => now()]);

    $ids = collect($this->getJson('/api/v1/projects')->assertOk()->json('data'))
        ->pluck('id');

    expect($ids->first())->toBe($newer->id)
        ->and($ids->last())->toBe($older->id);
});

it('shows a project by slug', function () {
    $project = Project::factory()->create(['slug' => 'meu-projeto']);

    $this->getJson('/api/v1/projects/meu-projeto')
        ->assertOk()
        ->assertJsonPath('data.id', $project->id)
        ->assertJsonPath('data.slug', 'meu-projeto');
});

it('returns 404 for an unknown slug', function () {
    $this->getJson('/api/v1/projects/does-not-exist')->assertNotFound();
});

it('exposes gallery images as temporary signed urls', function () {
    $project = Project::factory()
        ->has(ProjectImage::factory()->count(2), 'images')
        ->create();

    $images = $this->getJson("/api/v1/projects/{$project->slug}")
        ->assertOk()
        ->json('data.images');

    expect($images)->toHaveCount(2)
        ->and($images[0]['url'])->toContain('/api/v1/media/')
        ->and($images[0]['url'])->toContain('signature=');
});

it('requires authentication to create a project', function () {
    $this->postJson('/api/v1/projects', [])->assertUnauthorized();
});

it('forbids non-admins from creating a project', function () {
    $token = User::factory()->create()->createToken('auth')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/projects', [
        'name' => 'X',
        'short_description' => 'Y',
    ])->assertForbidden();
});

it('validates create input', function () {
    $token = adminToken();

    $this->withToken($token)->postJson('/api/v1/projects', [
        'code_url' => 'not-a-url',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'short_description', 'code_url']);
});

it('creates a project with uploaded images and a generated slug', function () {
    $token = adminToken();

    $response = $this->withToken($token)->post('/api/v1/projects', [
        'name' => 'Meu Projeto Incrível',
        'short_description' => 'Resumo curto',
        'full_description' => 'Descrição completa',
        'technologies' => ['Laravel', 'Vue'],
        'code_url' => 'https://github.com/me/proj',
        'images' => [
            UploadedFile::fake()->image('a.png'),
            UploadedFile::fake()->image('b.png'),
        ],
    ], ['Accept' => 'application/json'])->assertCreated();

    $response->assertJsonPath('data.name', 'Meu Projeto Incrível')
        ->assertJsonPath('data.slug', 'meu-projeto-incrivel')
        ->assertJsonPath('data.technologies', ['Laravel', 'Vue'])
        ->assertJsonCount(2, 'data.images');

    $project = Project::firstOrFail();
    expect($project->images)->toHaveCount(2);
    Storage::disk('local')->assertExists($project->images->first()->path);
});

it('generates a unique slug when the name collides', function () {
    $token = adminToken();

    $this->withToken($token)->postJson('/api/v1/projects', [
        'name' => 'Projeto', 'short_description' => 'a',
    ])->assertCreated();

    $this->withToken($token)->postJson('/api/v1/projects', [
        'name' => 'Projeto', 'short_description' => 'b',
    ])->assertCreated()->assertJsonPath('data.slug', 'projeto-2');
});

it('updates a project scalar fields via PUT', function () {
    $token = adminToken();
    $project = Project::factory()->create();

    $this->withToken($token)->putJson("/api/v1/projects/{$project->id}", [
        'name' => 'Renomeado',
        'short_description' => 'Novo resumo',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Renomeado')
        ->assertJsonPath('data.slug', $project->slug); // slug stays stable
});

it('adds and removes gallery images on update', function () {
    $token = adminToken();
    $project = Project::factory()
        ->has(ProjectImage::factory()->count(2), 'images')
        ->create();
    $toRemove = $project->images->first();

    // File uploads on PUT use POST method spoofing (PHP only parses multipart on POST).
    $this->withToken($token)->post("/api/v1/projects/{$project->id}", [
        '_method' => 'PUT',
        'removed_images' => [$toRemove->id],
        'images' => [UploadedFile::fake()->image('new.png')],
    ], ['Accept' => 'application/json'])->assertOk();

    expect($project->fresh()->images)->toHaveCount(2) // 2 - 1 removed + 1 added
        ->and(ProjectImage::whereKey($toRemove->id)->exists())->toBeFalse();
});

it('forbids non-admins from deleting a project', function () {
    $token = User::factory()->create()->createToken('auth')->plainTextToken;
    $project = Project::factory()->create();

    $this->withToken($token)->deleteJson("/api/v1/projects/{$project->id}")
        ->assertForbidden();
});

it('deletes a project and its image files', function () {
    $token = adminToken();

    $id = $this->withToken($token)->post('/api/v1/projects', [
        'name' => 'Para Deletar',
        'short_description' => 'x',
        'images' => [UploadedFile::fake()->image('x.png')],
    ], ['Accept' => 'application/json'])->assertCreated()->json('data.id');

    $path = Project::findOrFail($id)->images->firstOrFail()->path;
    Storage::disk('local')->assertExists($path);

    $this->withToken($token)->deleteJson("/api/v1/projects/{$id}")->assertNoContent();

    expect(Project::find($id))->toBeNull()
        ->and(ProjectImage::where('project_id', $id)->count())->toBe(0);
    Storage::disk('local')->assertMissing($path);
});

it('serves media only with a valid signature', function () {
    $token = adminToken();

    $url = $this->withToken($token)->post('/api/v1/projects', [
        'name' => 'Com Imagem',
        'short_description' => 'x',
        'images' => [UploadedFile::fake()->image('shot.png')],
    ], ['Accept' => 'application/json'])->assertCreated()->json('data.images.0.url');

    $this->get($url)->assertOk();

    // Strip the signature query → the signed middleware rejects it.
    $this->get(strtok($url, '?'))->assertForbidden();
});
