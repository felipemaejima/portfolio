<?php

namespace App\Modules\Service\Resources;

use App\Modules\Service\Models\Service;
use App\Support\Http\Concerns\ExposesRequesterRole;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Service
 */
class ServiceResource extends JsonResource
{
    use ExposesRequesterRole;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'role' => $this->requesterRole($request),
        ];
    }
}
