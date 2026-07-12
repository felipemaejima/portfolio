<?php

use App\Modules\Project\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public — read-only.
Route::get('projects', [ProjectController::class, 'index']);
Route::get('projects/{slug}', [ProjectController::class, 'show']);

// Admin — requires a valid bearer token (global AD-2); writes revalidated by policy.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('projects', [ProjectController::class, 'store']);
    Route::put('projects/{project}', [ProjectController::class, 'update']);
    Route::delete('projects/{project}', [ProjectController::class, 'destroy']);
});
