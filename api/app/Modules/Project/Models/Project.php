<?php

namespace App\Modules\Project\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A portfolio project. `slug` is derived from the name at creation time and is
 * guarded from mass assignment — it is set explicitly by the service and stays
 * stable so detail URLs never break (api spec §5).
 */
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'short_description',
        'full_description',
        'technologies',
        'code_url',
        'demo_url',
    ];

    /**
     * @return HasMany<ProjectImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('position');
    }

    /**
     * Newest first — projects are a temporal collection (global §6).
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('created_at');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'technologies' => 'array',
        ];
    }

    protected static function newFactory(): ProjectFactory
    {
        return ProjectFactory::new();
    }
}
