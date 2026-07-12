<?php

use App\Modules\Skill\Controllers\SkillCategoryController;
use App\Modules\Skill\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// Public — categories with nested skills.
Route::get('skill-categories', [SkillCategoryController::class, 'index']);

// Admin.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('skill-categories', [SkillCategoryController::class, 'store']);
    Route::put('skill-categories/{skillCategory}', [SkillCategoryController::class, 'update']);
    Route::delete('skill-categories/{skillCategory}', [SkillCategoryController::class, 'destroy']);

    Route::post('skills', [SkillController::class, 'store']);
    Route::put('skills/{skill}', [SkillController::class, 'update']);
    Route::delete('skills/{skill}', [SkillController::class, 'destroy']);
});
