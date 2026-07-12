<?php

namespace App\Modules\Auth\Resources;

use App\Models\User;
use App\Support\Http\Concerns\ExposesRequesterRole;
use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The public "Sobre" section (global §3). Exposes presentation fields only —
 * never the login email or password hash. Carries the requester's `role`
 * capability so the front knows whether to show edit controls (global §5).
 *
 * @mixin User
 */
class ProfileResource extends JsonResource
{
    use ExposesRequesterRole;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'location' => $this->location,
            'availability' => $this->enumValues($this->availability),
            'work_modes' => $this->enumValues($this->work_modes),
            'languages' => $this->languages ?? [],
            'profile_image' => $this->profile_image,
            'role' => $this->requesterRole($request),
        ];
    }

    /**
     * Map an enum collection/array to its backing values.
     *
     * @return array<int, mixed>
     */
    private function enumValues(mixed $value): array
    {
        return collect($value ?? [])
            ->map(fn($case) => $case instanceof BackedEnum ? $case->value : $case)
            ->values()
            ->all();
    }
}
