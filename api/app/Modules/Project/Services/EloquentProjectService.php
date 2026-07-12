<?php

namespace App\Modules\Project\Services;

use App\Modules\Project\Models\Project;
use App\Modules\Project\Models\ProjectImage;
use App\Modules\Project\Services\Contracts\ProjectService;
use App\Support\Storage\Contracts\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class EloquentProjectService implements ProjectService
{
    public function __construct(private readonly MediaStorage $storage) {}

    public function list(): Collection
    {
        return Project::ordered()->with('images')->get()
            ->each(fn (Project $project) => $this->attachImageUrls($project));
    }

    public function findBySlug(string $slug): Project
    {
        $project = Project::where('slug', $slug)->with('images')->firstOrFail();

        return $this->attachImageUrls($project);
    }

    public function create(array $data, array $images): Project
    {
        $project = new Project($data);
        $project->slug = $this->uniqueSlug($data['name']);
        $project->save();

        $this->storeImages($project, $images);

        return $this->attachImageUrls($project->load('images'));
    }

    public function update(Project $project, array $data, array $images, array $removedImageIds): Project
    {
        $project->fill($data)->save();

        $this->removeImages($project, $removedImageIds);
        $this->storeImages($project, $images);

        return $this->attachImageUrls($project->load('images'));
    }

    public function delete(Project $project): void
    {
        foreach ($project->images as $image) {
            $this->storage->delete($image->path);
        }

        $project->delete(); // cascade removes the image rows
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    private function storeImages(Project $project, array $images): void
    {
        $position = (int) $project->images()->max('position');

        foreach ($images as $image) {
            $project->images()->create([
                'path' => $this->storage->store($image, "projects/{$project->id}"),
                'position' => ++$position,
            ]);
        }
    }

    /**
     * @param  array<int, string>  $ids
     */
    private function removeImages(Project $project, array $ids): void
    {
        if ($ids === []) {
            return;
        }

        foreach ($project->images()->whereIn('id', $ids)->get() as $image) {
            $this->storage->delete($image->path);
            $image->delete();
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'project';
        $slug = $base;
        $suffix = 2;

        while (Project::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    /**
     * Attach the temporary signed URL to each gallery image (api spec §5). The
     * `url` is a transient attribute used only for serialization.
     */
    private function attachImageUrls(Project $project): Project
    {
        $project->images->each(function (ProjectImage $image) {
            $image->url = $this->storage->url($image->path);
        });

        return $project;
    }
}
