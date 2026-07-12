<?php

namespace App\Modules\Skill\Models;

use Database\Factories\SkillCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkillCategory extends Model
{
    /** @use HasFactory<SkillCategoryFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['name'];

    /**
     * @return HasMany<Skill, $this>
     */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'category_id')->orderBy('name');
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('name');
    }

    protected static function newFactory(): SkillCategoryFactory
    {
        return SkillCategoryFactory::new();
    }
}
