<?php

use App\Http\Controllers\Api\MemberApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes (no auth required)
|--------------------------------------------------------------------------
| Consumed by the frontend via Axios and available to external clients.
*/

Route::prefix('v1')->group(function () {
    Route::get('/members',        [MemberApiController::class, 'index']);
    Route::get('/members/{member}', [MemberApiController::class, 'show']);
    Route::get('/plans',          [MemberApiController::class, 'plans']);
    Route::get('/stats',          [MemberApiController::class, 'stats']);
});
