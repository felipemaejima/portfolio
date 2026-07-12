<?php

namespace Database\Factories;

use App\Modules\Education\Models\Education;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Education>
 */
class EducationFactory extends Factory
{
    protected $model = Education::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->numberBetween(2005, 2018);

        return [
            'course_name' => fake()->words(3, true),
            'institution' => fake()->company(),
            'start_year' => $start,
            'end_year' => fake()->optional()->numberBetween($start, $start + 5),
        ];
    }
}
