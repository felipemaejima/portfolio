<?php

namespace App\Modules\Contact\Services\Contracts;

use App\Modules\Contact\Models\ContactLink;
use Illuminate\Support\Collection;

interface ContactLinkService
{
    /**
     * @return Collection<int, ContactLink>
     */
    public function list(): Collection;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): ContactLink;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(ContactLink $link, array $data): ContactLink;

    public function delete(ContactLink $link): void;
}
