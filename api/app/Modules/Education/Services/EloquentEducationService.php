<?php

namespace App\Modules\Education\Services;

use App\Modules\Education\Models\Education;
use App\Modules\Education\Services\Contracts\EducationService;
use Illuminate\Support\Collection;

class EloquentEducationService implements EducationService
{
    public function list(): Collection
    {
        return Education::ordered()->get();
    }

    public function create(array $data): Education
    {
        return Education::create($data);
    }

    public function update(Education $education, array $data): Education
    {
        $education->update($data);

        return $education;
    }

    public function delete(Education $education): void
    {
        $education->delete();
    }
}
