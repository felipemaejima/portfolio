<?php

namespace App\Modules\Skill\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSkillRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'uuid', 'exists:skill_categories,id'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
