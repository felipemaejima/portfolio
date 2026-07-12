<?php

namespace App\Support\Storage\Contracts;

use Illuminate\Http\UploadedFile;

/**
 * Abstraction over where media (images, generated PDFs) is stored and how it is
 * exposed (api spec §5). Callers never touch a concrete disk or know the storage
 * provider; they get back a stored path and, on read, a temporary signed URL.
 * Swapping local disk for a cloud bucket is a matter of rebinding this contract.
 */
interface MediaStorage
{
    /**
     * Persist an uploaded file under the given directory and return its path.
     */
    public function store(UploadedFile $file, string $directory): string;

    /**
     * Persist raw contents (e.g. a generated PDF) at the given path and return it.
     */
    public function put(string $path, string $contents): string;

    /**
     * A temporary, signed URL granting time-limited access to the stored path.
     */
    public function url(string $path): string;

    /**
     * Remove a stored file. No-op when the path does not exist.
     */
    public function delete(string $path): void;
}
