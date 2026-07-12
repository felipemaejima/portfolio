<?php

namespace App\Modules\Project\Services\Contracts;

use App\Modules\Project\Models\Project;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

interface ProjectService
{
    /**
     * All projects, newest first, with gallery images and their URLs loaded.
     *
     * @return Collection<int, Project>
     */
    public function list(): Collection;

    /**
     * @throws ModelNotFoundException<Project>
     */
    public function findBySlug(string $slug): Project;

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images
     */
    public function create(array $data, array $images): Project;

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images  new images to append
     * @param  array<int, string>  $removedImageIds  ids of images to delete
     */
    public function update(Project $project, array $data, array $images, array $removedImageIds): Project;

    public function delete(Project $project): void;
}
