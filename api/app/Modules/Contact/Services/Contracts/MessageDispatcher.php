<?php

namespace App\Modules\Contact\Services\Contracts;

use App\Modules\Contact\Models\ContactMessage;

/**
 * The seam that isolates message dispatch (global AD-7). The initial adapter
 * enqueues locally; a future one can hand off to an external microservice
 * without touching the controller or the public POST /contact-messages contract.
 */
interface MessageDispatcher
{
    public function dispatch(ContactMessage $message): void;
}
