<?php

namespace App\Modules\Contact\Providers;

use App\Modules\Contact\Models\ContactLink;
use App\Modules\Contact\Models\ContactMessage;
use App\Modules\Contact\Policies\ContactLinkPolicy;
use App\Modules\Contact\Policies\ContactMessagePolicy;
use App\Modules\Contact\Services\Contracts\ContactLinkService;
use App\Modules\Contact\Services\Contracts\ContactMessageService;
use App\Modules\Contact\Services\Contracts\MessageDispatcher;
use App\Modules\Contact\Services\EloquentContactLinkService;
use App\Modules\Contact\Services\EloquentContactMessageService;
use App\Modules\Contact\Services\QueuedMessageDispatcher;
use App\Support\Modules\ModuleServiceProvider;

class ContactServiceProvider extends ModuleServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ContactLinkService::class => EloquentContactLinkService::class,
        ContactMessageService::class => EloquentContactMessageService::class,
        MessageDispatcher::class => QueuedMessageDispatcher::class,
    ];

    /**
     * @var array<class-string, class-string>
     */
    protected array $policies = [
        ContactLink::class => ContactLinkPolicy::class,
        ContactMessage::class => ContactMessagePolicy::class,
    ];

    protected function routes(): ?string
    {
        return __DIR__.'/../routes.php';
    }
}
