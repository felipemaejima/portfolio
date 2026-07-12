<?php

use App\Modules\Education\Controllers\EducationController;
use Illuminate\Support\Facades\Route;

// Public.
Route::get('education', [EducationController::class, 'index']);

// Admin.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('education', [EducationController::class, 'store']);
    Route::put('education/{education}', [EducationController::class, 'update']);
    Route::delete('education/{education}', [EducationController::class, 'destroy']);
});
