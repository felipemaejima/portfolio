<?php

namespace App\Modules\Contact\Services;

use App\Modules\Contact\Models\ContactLink;
use App\Modules\Contact\Services\Contracts\ContactLinkService;
use Illuminate\Support\Collection;

class EloquentContactLinkService implements ContactLinkService
{
    public function list(): Collection
    {
        return ContactLink::ordered()->get();
    }

    public function create(array $data): ContactLink
    {
        return ContactLink::create($data);
    }

    public function update(ContactLink $link, array $data): ContactLink
    {
        $link->update($data);

        return $link;
    }

    public function delete(ContactLink $link): void
    {
        $link->delete();
    }
}
