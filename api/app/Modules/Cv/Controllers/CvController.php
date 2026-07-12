<?php

namespace App\Modules\Cv\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Cv\Services\Contracts\CvGenerator;
use App\Support\Storage\Contracts\MediaStorage;
use Illuminate\Http\JsonResponse;

class CvController extends Controller
{
    public function __construct(
        private readonly CvGenerator $generator,
        private readonly MediaStorage $storage,
    ) {}

    /**
     * Public — generate the CV on demand and return a temporary download URL.
     */
    public function show(): JsonResponse
    {
        $path = $this->generator->generate();

        return response()->json(['url' => $this->storage->url($path)]);
    }
}
