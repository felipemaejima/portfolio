<?php

namespace App\Modules\Skill\Resources;

use App\Modules\Skill\Models\SkillCategory;
use App\Support\Http\Concerns\ExposesRequesterRole;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SkillCategory
 */
class SkillCategoryResource extends JsonResource
{
    use ExposesRequesterRole;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'skills' => SkillResource::collection($this->whenLoaded('skills')),
            'role' => $this->requesterRole($request),
        ];
    }
}
