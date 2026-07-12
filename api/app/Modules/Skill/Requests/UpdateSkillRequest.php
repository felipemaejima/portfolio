<?php

namespace App\Modules\Skill\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSkillRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['sometimes', 'uuid', 'exists:skill_categories,id'],
            'name' => ['sometimes', 'string', 'max:255'],
        ];
    }
}
