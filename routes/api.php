<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\AuthController;

use App\Http\Controllers\Api\Payment\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes - Version 1
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->middleware(['throttle:60,1'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authentication Module (JWT)
    |--------------------------------------------------------------------------
    */
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');

        Route::middleware(['custom.jwt.auth'])->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Payment Module (Webhooks)
    |--------------------------------------------------------------------------
    */
    Route::prefix('payment')->group(function () {
        Route::post('notification', [PaymentController::class, 'notification']);
    });
});
