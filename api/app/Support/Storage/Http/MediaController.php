<?php

namespace App\Support\Storage\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams a stored media file. The route is guarded by the `signed` middleware,
 * so only holders of a valid, unexpired signed URL (issued by DiskMediaStorage)
 * can read it — the private disk is never exposed directly.
 */
class MediaController
{
    public function __invoke(Request $request, string $path): StreamedResponse
    {
        $disk = Storage::disk(config('media.disk'));

        abort_unless($disk->exists($path), 404);

        return $disk->response($path);
    }
}
