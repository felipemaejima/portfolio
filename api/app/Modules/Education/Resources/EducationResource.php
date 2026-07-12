<?php

namespace App\Modules\Education\Resources;

use App\Modules\Education\Models\Education;
use App\Support\Http\Concerns\ExposesRequesterRole;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Education
 */
class EducationResource extends JsonResource
{
    use ExposesRequesterRole;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_name' => $this->course_name,
            'institution' => $this->institution,
            'start_year' => $this->start_year,
            'end_year' => $this->end_year,
            'role' => $this->requesterRole($request),
        ];
    }
}
