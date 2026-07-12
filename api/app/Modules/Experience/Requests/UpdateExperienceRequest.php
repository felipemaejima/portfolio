<?php

namespace App\Modules\Experience\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExperienceRequest extends FormRequest
{
    /**
     * Backfill the current start_date on partial updates so the after_or_equal
     * check compares end_date against the effective (existing) start_date.
     */
    protected function prepareForValidation(): void
    {
        $experience = $this->route('experience');

        if ($experience !== null && ! $this->has('start_date')) {
            $this->merge(['start_date' => $experience->start_date->format('Y-m-d')]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'role' => ['sometimes', 'string', 'max:255'],
            'company_name' => ['sometimes', 'string', 'max:255'],
            'activities' => ['sometimes', 'string'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }
}
