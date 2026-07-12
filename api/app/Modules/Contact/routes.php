<?php

use App\Modules\Contact\Controllers\ContactLinkController;
use App\Modules\Contact\Controllers\ContactMessageController;
use Illuminate\Support\Facades\Route;

// Public.
Route::get('contact-links', [ContactLinkController::class, 'index']);
Route::post('contact-messages', [ContactMessageController::class, 'store'])->middleware('throttle:10,1');

// Admin.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('contact-links', [ContactLinkController::class, 'store']);
    Route::put('contact-links/{contactLink}', [ContactLinkController::class, 'update']);
    Route::delete('contact-links/{contactLink}', [ContactLinkController::class, 'destroy']);

    Route::get('contact-messages', [ContactMessageController::class, 'index']);
});
