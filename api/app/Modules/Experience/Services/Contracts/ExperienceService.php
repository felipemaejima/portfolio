<?php

namespace App\Modules\Experience\Services\Contracts;

use App\Modules\Experience\Models\Experience;
use Illuminate\Support\Collection;

interface ExperienceService
{
    /**
     * @return Collection<int, Experience>
     */
    public function list(): Collection;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Experience;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Experience $experience, array $data): Experience;

    public function delete(Experience $experience): void;
}
