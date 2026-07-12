<?php

namespace App\Modules\Project\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'short_description' => ['sometimes', 'string', 'max:500'],
            'full_description' => ['sometimes', 'nullable', 'string'],
            'technologies' => ['sometimes', 'nullable', 'array'],
            'technologies.*' => ['string', 'max:100'],
            'code_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'demo_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
            'removed_images' => ['nullable', 'array'],
            'removed_images.*' => ['string', 'exists:project_images,id'],
        ];
    }
}
