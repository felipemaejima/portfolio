<?php

namespace App\Modules\Auth\Requests;

use App\Modules\Auth\Enums\Availability;
use App\Modules\Auth\Enums\LanguageLevel;
use App\Modules\Auth\Enums\WorkMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Authorization is enforced in the controller via the UserPolicy.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],

            'location' => ['sometimes', 'nullable', 'array'],
            'location.city' => ['nullable', 'string', 'max:255'],
            'location.state' => ['nullable', 'string', 'max:255'],
            'location.country' => ['nullable', 'string', 'max:255'],

            'availability' => ['sometimes', 'array'],
            'availability.*' => [Rule::enum(Availability::class)],

            'work_modes' => ['sometimes', 'array'],
            'work_modes.*' => [Rule::enum(WorkMode::class)],

            'languages' => ['sometimes', 'array'],
            'languages.*.language' => ['required_with:languages', 'string', 'max:255'],
            'languages.*.level' => ['required_with:languages', Rule::enum(LanguageLevel::class)],

            'profile_image' => ['sometimes', 'nullable', 'string', 'max:2048'],
        ];
    }
}
