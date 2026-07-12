<?php

namespace App\Modules\Contact\Jobs;

use App\Modules\Contact\Models\ContactMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Queued hand-off for a received contact message. The message is already
 * persisted; forwarding/sending will be performed here (or delegated to the
 * external dispatch microservice) in a future phase (global AD-7). For now it is
 * a no-op placeholder that establishes the asynchronous seam.
 */
class ForwardContactMessage implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $message) {}

    public function handle(): void
    {
        // Intentionally empty until the external dispatch service is introduced.
    }
}
