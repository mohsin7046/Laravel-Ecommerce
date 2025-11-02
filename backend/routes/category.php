<?php

use App\Constants\AppConstants;
use App\Http\Controllers\CategoryController;
use App\Http\Middleware\TokenMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get(AppConstants::ROUTE_CATEGORY, [CategoryController::class, 'index'])
        ->name(AppConstants::ROUTE_NAME_GET_CATEGORY);

    Route::get(AppConstants::ROUTE_CATEGORY . '/{id}', [CategoryController::class, 'show'])
        ->name(AppConstants::ROUTE_NAME_GET_CATEGORY_BY_ID);
});
