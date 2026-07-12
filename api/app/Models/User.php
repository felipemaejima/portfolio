<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Modules\Auth\Enums\Availability;
use App\Modules\Auth\Enums\Role;
use App\Modules\Auth\Enums\WorkMode;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * The single admin user. Its presentation fields double as the public "Sobre"
 * section (global §3). `role` is intentionally excluded from mass assignment so
 * it can never be escalated through a profile update.
 */
#[Fillable(['name', 'email', 'password', 'description', 'location', 'availability', 'work_modes', 'languages', 'profile_image'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    /**
     * Mirror the database default so unsaved instances have the correct role.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'user',
    ];

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    /**
     * Limit the query to admin users (the profile owner).
     */
    #[Scope]
    protected function admin(Builder $query): void
    {
        $query->where('role', Role::Admin);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'location' => 'array',
            'availability' => AsEnumCollection::of(Availability::class),
            'work_modes' => AsEnumCollection::of(WorkMode::class),
            'languages' => 'array',
        ];
    }
}
