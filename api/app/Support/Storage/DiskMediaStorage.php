<?php

namespace App\Support\Storage;

use App\Support\Storage\Contracts\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

/**
 * Filesystem-backed {@see MediaStorage}. Writes to a configured (typically
 * private) disk and hands out temporary signed URLs that resolve through the
 * media route (api spec §5) — the file is never made permanently public.
 */
class DiskMediaStorage implements MediaStorage
{
    public function __construct(
        private readonly string $disk,
        private readonly int $ttlMinutes,
    ) {}

    public function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, $this->disk);
    }

    public function put(string $path, string $contents): string
    {
        Storage::disk($this->disk)->put($path, $contents);

        return $path;
    }

    public function url(string $path): string
    {
        return URL::temporarySignedRoute(
            'media.show',
            now()->addMinutes($this->ttlMinutes),
            ['path' => $path],
        );
    }

    public function delete(string $path): void
    {
        Storage::disk($this->disk)->delete($path);
    }
}
