<?php

namespace Database\Factories;

use App\Modules\Contact\Models\ContactLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactLink>
 */
class ContactLinkFactory extends Factory
{
    protected $model = ContactLink::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => fake()->randomElement(['Email', 'LinkedIn', 'GitHub']),
            'value' => fake()->url(),
        ];
    }
}
