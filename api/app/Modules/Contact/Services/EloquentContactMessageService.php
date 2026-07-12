<?php

namespace App\Modules\Contact\Services;

use App\Modules\Contact\Models\ContactMessage;
use App\Modules\Contact\Services\Contracts\ContactMessageService;
use App\Modules\Contact\Services\Contracts\MessageDispatcher;
use Illuminate\Support\Collection;

class EloquentContactMessageService implements ContactMessageService
{
    public function __construct(private readonly MessageDispatcher $dispatcher) {}

    public function list(): Collection
    {
        return ContactMessage::ordered()->get();
    }

    public function send(array $data): ContactMessage
    {
        $message = ContactMessage::create($data);

        $this->dispatcher->dispatch($message);

        return $message;
    }
}
