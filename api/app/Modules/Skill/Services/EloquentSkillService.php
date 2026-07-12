<?php

namespace App\Modules\Skill\Services;

use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Models\SkillCategory;
use App\Modules\Skill\Services\Contracts\SkillService;
use Illuminate\Support\Collection;

class EloquentSkillService implements SkillService
{
    public function listCategories(): Collection
    {
        return SkillCategory::ordered()->with('skills')->get();
    }

    public function createCategory(array $data): SkillCategory
    {
        return SkillCategory::create($data);
    }

    public function updateCategory(SkillCategory $category, array $data): SkillCategory
    {
        $category->update($data);

        return $category;
    }

    public function deleteCategory(SkillCategory $category): void
    {
        $category->delete();
    }

    public function createSkill(array $data): Skill
    {
        return Skill::create($data);
    }

    public function updateSkill(Skill $skill, array $data): Skill
    {
        $skill->update($data);

        return $skill;
    }

    public function deleteSkill(Skill $skill): void
    {
        $skill->delete();
    }
}
