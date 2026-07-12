<?php

namespace App\Modules\Experience\Resources;

use App\Modules\Experience\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The domain field `role` (job title) occupies the `role` key, so this resource
 * does not carry the requester-capability hint; the front derives edit rights
 * from the `me` endpoint instead.
 *
 * @mixin Experience
 */
class ExperienceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'role' => $this->role,
            'company_name' => $this->company_name,
            'activities' => $this->activities,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
        ];
    }
}
