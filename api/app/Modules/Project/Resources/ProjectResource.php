<?php

namespace App\Modules\Project\Resources;

use App\Modules\Project\Models\Project;
use App\Support\Http\Concerns\ExposesRequesterRole;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Project
 */
class ProjectResource extends JsonResource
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
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'full_description' => $this->full_description,
            'technologies' => $this->technologies ?? [],
            'code_url' => $this->code_url,
            'demo_url' => $this->demo_url,
            'images' => ProjectImageResource::collection($this->whenLoaded('images')),
            'role' => $this->requesterRole($request),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
