<?php

use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Auth\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public — no authentication required.
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::get('profile', [ProfileController::class, 'show']);

// Admin — requires a valid bearer token (global AD-2).
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
    Route::put('profile', [ProfileController::class, 'update']);
});
