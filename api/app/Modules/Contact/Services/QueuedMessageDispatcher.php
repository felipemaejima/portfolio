<?php

namespace App\Modules\Contact\Services;

use App\Modules\Contact\Jobs\ForwardContactMessage;
use App\Modules\Contact\Models\ContactMessage;
use App\Modules\Contact\Services\Contracts\MessageDispatcher;

class QueuedMessageDispatcher implements MessageDispatcher
{
    public function dispatch(ContactMessage $message): void
    {
        ForwardContactMessage::dispatch($message);
    }
}
