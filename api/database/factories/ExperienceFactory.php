<?php

namespace Database\Factories;

use App\Modules\Experience\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    protected $model = Experience::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role' => fake()->jobTitle(),
            'company_name' => fake()->company(),
            'activities' => fake()->paragraph(),
            'start_date' => fake()->dateTimeBetween('-6 years', '-1 year')->format('Y-m-01'),
            'end_date' => fake()->optional()->dateTimeBetween('-1 year', 'now')?->format('Y-m-01'),
        ];
    }
}
