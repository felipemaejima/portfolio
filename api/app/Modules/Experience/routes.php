<?php

use App\Modules\Experience\Controllers\ExperienceController;
use Illuminate\Support\Facades\Route;

// Public.
Route::get('experiences', [ExperienceController::class, 'index']);

// Admin.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('experiences', [ExperienceController::class, 'store']);
    Route::put('experiences/{experience}', [ExperienceController::class, 'update']);
    Route::delete('experiences/{experience}', [ExperienceController::class, 'destroy']);
});
