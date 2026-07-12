<?php

namespace App\Modules\Contact\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A message left by a visitor. Persisted for the admin's history and enqueued
 * for dispatch; the actual sending is delegated to an external service (AD-7).
 */
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'email', 'message'];

    /**
     * Newest first for the admin's inbox view.
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('created_at');
    }

    protected static function newFactory(): ContactMessageFactory
    {
        return ContactMessageFactory::new();
    }
}
