<?php

namespace App\Modules\Education\Models;

use Database\Factories\EducationFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    /** @use HasFactory<EducationFactory> */
    use HasFactory, HasUuids;

    protected $table = 'education';

    protected $fillable = ['course_name', 'institution', 'start_year', 'end_year'];

    /**
     * Newest first — education is a temporal collection (global §6).
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('start_year');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
        ];
    }

    protected static function newFactory(): EducationFactory
    {
        return EducationFactory::new();
    }
}
