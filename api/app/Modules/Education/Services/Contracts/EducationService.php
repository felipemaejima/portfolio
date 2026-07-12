<?php

namespace App\Modules\Education\Services\Contracts;

use App\Modules\Education\Models\Education;
use Illuminate\Support\Collection;

interface EducationService
{
    /**
     * @return Collection<int, Education>
     */
    public function list(): Collection;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Education;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Education $education, array $data): Education;

    public function delete(Education $education): void;
}
