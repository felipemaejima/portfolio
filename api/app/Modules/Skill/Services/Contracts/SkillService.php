<?php

namespace App\Modules\Skill\Services\Contracts;

use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Models\SkillCategory;
use Illuminate\Support\Collection;

interface SkillService
{
    /**
     * Categories with their nested skills (public read).
     *
     * @return Collection<int, SkillCategory>
     */
    public function listCategories(): Collection;

    /**
     * @param  array<string, mixed>  $data
     */
    public function createCategory(array $data): SkillCategory;

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCategory(SkillCategory $category, array $data): SkillCategory;

    public function deleteCategory(SkillCategory $category): void;

    /**
     * @param  array<string, mixed>  $data
     */
    public function createSkill(array $data): Skill;

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateSkill(Skill $skill, array $data): Skill;

    public function deleteSkill(Skill $skill): void;
}
