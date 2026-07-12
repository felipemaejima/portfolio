<?php

namespace Database\Factories;

use App\Modules\Project\Models\Project;
use App\Modules\Project\Models\ProjectImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectImage>
 */
class ProjectImageFactory extends Factory
{
    protected $model = ProjectImage::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'path' => 'projects/'.fake()->uuid().'/'.fake()->lexify('????????').'.png',
            'position' => fake()->numberBetween(0, 10),
        ];
    }
}
