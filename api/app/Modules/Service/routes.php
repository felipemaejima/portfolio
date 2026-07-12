<?php

use App\Modules\Service\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Public.
Route::get('services', [ServiceController::class, 'index']);

// Admin.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('services', [ServiceController::class, 'store']);
    Route::put('services/{service}', [ServiceController::class, 'update']);
    Route::delete('services/{service}', [ServiceController::class, 'destroy']);
});
