<?php

namespace App\Modules\Project\Models;

use Database\Factories\ProjectImageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A single image in a project's gallery. `path` is the key on the media disk;
 * the public temporary URL is derived from it at serialization time.
 */
class ProjectImage extends Model
{
    /** @use HasFactory<ProjectImageFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'path',
        'position',
    ];

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    protected static function newFactory(): ProjectImageFactory
    {
        return ProjectImageFactory::new();
    }
}
