<?php

use App\Modules\Cv\Controllers\CvController;
use Illuminate\Support\Facades\Route;

// Public — the CV is generated on demand from live data.
Route::get('cv', [CvController::class, 'show']);
