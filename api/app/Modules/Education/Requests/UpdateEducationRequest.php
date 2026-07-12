<?php

namespace App\Modules\Education\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEducationRequest extends FormRequest
{
    /**
     * Backfill the current start_year on partial updates so the gte check
     * compares end_year against the effective (existing) start_year.
     */
    protected function prepareForValidation(): void
    {
        $education = $this->route('education');

        if ($education !== null && ! $this->has('start_year')) {
            $this->merge(['start_year' => $education->start_year]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'course_name' => ['sometimes', 'string', 'max:255'],
            'institution' => ['sometimes', 'string', 'max:255'],
            'start_year' => ['sometimes', 'integer', 'min:1950', 'max:2100'],
            'end_year' => ['nullable', 'integer', 'min:1950', 'max:2100', 'gte:start_year'],
        ];
    }
}
