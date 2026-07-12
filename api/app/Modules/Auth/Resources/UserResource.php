<?php

namespace App\Modules\Auth\Resources;

use App\Models\User;
use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The authenticated admin's own record (feeds `me` and profile-update responses).
 * Includes the login email because it is the requester's own data; the password
 * hash is never exposed.
 *
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role?->value,
            'description' => $this->description,
            'location' => $this->location,
            'availability' => $this->enumValues($this->availability),
            'work_modes' => $this->enumValues($this->work_modes),
            'languages' => $this->languages ?? [],
            'profile_image' => $this->profile_image,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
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
            ->map(fn ($case) => $case instanceof BackedEnum ? $case->value : $case)
            ->values()
            ->all();
    }
}
