<?php

namespace App\Modules\Contact\Resources;

use App\Modules\Contact\Models\ContactLink;
use App\Support\Http\Concerns\ExposesRequesterRole;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ContactLink
 */
class ContactLinkResource extends JsonResource
{
    use ExposesRequesterRole;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'value' => $this->value,
            'role' => $this->requesterRole($request),
        ];
    }
}
