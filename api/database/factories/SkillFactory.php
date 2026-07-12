<?php

namespace Database\Factories;

use App\Modules\Skill\Models\Skill;
use App\Modules\Skill\Models\SkillCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    protected $model = Skill::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => SkillCategory::factory(),
            'name' => fake()->unique()->word(),
        ];
    }
}
