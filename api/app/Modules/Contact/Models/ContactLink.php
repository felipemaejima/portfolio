<?php

namespace App\Modules\Contact\Models;

use Database\Factories\ContactLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactLink extends Model
{
    /** @use HasFactory<ContactLinkFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['label', 'value'];

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('created_at');
    }

    protected static function newFactory(): ContactLinkFactory
    {
        return ContactLinkFactory::new();
    }
}
