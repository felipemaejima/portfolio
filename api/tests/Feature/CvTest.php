<?php

use App\Models\User;
use App\Modules\Education\Models\Education;
use App\Modules\Experience\Models\Experience;
use App\Modules\Service\Models\Service;
use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Models\SkillCategory;
use Illuminate\Support\Facades\Storage;

it('generates a cv and returns a temporary download url', function () {
    Storage::fake('local');
    User::factory()->admin()->withProfile()->create();
    Experience::factory()->create();
    Education::factory()->create();
    $category = SkillCategory::factory()->create();
    Skill::factory()->create(['category_id' => $category->id]);
    Service::factory()->create();

    $url = $this->getJson('/api/v1/cv')->assertOk()->json('url');

    expect($url)->toContain('/api/v1/media/')
        ->and($url)->toContain('signature=')
        ->and(Storage::disk('local')->allFiles())->not->toBeEmpty();
});

it('serves the generated cv pdf via the signed url', function () {
    Storage::fake('local');
    User::factory()->admin()->withProfile()->create();

    $url = $this->getJson('/api/v1/cv')->json('url');

    $this->get($url)->assertOk();
});

it('returns 404 when there is no admin profile', function () {
    $this->getJson('/api/v1/cv')->assertNotFound();
});
