<?php

namespace App\Modules\Experience\Services;

use App\Modules\Experience\Models\Experience;
use App\Modules\Experience\Services\Contracts\ExperienceService;
use Illuminate\Support\Collection;

class EloquentExperienceService implements ExperienceService
{
    public function list(): Collection
    {
        return Experience::ordered()->get();
    }

    public function create(array $data): Experience
    {
        return Experience::create($data);
    }

    public function update(Experience $experience, array $data): Experience
    {
        $experience->update($data);

        return $experience;
    }

    public function delete(Experience $experience): void
    {
        $experience->delete();
    }
}
