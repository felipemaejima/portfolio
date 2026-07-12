<?php

namespace App\Modules\Contact\Services\Contracts;

use App\Modules\Contact\Models\ContactMessage;
use Illuminate\Support\Collection;

interface ContactMessageService
{
    /**
     * The admin's message history, newest first.
     *
     * @return Collection<int, ContactMessage>
     */
    public function list(): Collection;

    /**
     * Persist a visitor's message and enqueue it for dispatch (AD-7).
     *
     * @param  array<string, mixed>  $data
     */
    public function send(array $data): ContactMessage;
}
