<?php

namespace Database\Factories;

use App\Modules\Project\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 1000000),
            'short_description' => fake()->sentence(),
            'full_description' => fake()->paragraph(),
            'technologies' => ['Laravel', 'Vue', 'PostgreSQL'],
            'code_url' => fake()->url(),
            'demo_url' => fake()->url(),
        ];
    }
}
