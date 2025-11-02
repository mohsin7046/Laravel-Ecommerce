<?php

use App\Constants\AppConstants;
use App\Http\Controllers\ProductPublishedController;
use App\Http\Middleware\TokenMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get(AppConstants::ROUTE_PRODUCT_PUBLISH, [ProductPublishedController::class, 'index'])
        ->name(AppConstants::ROUTE_NAME_GET_PUBLISH);

    Route::post(AppConstants::ROUTE_PRODUCT_PUBLISH, [ProductPublishedController::class, 'store'])
        ->name(AppConstants::ROUTE_NAME_CREATE_PRODUCT_PUBLISH);

    Route::put(AppConstants::ROUTE_PRODUCT_PUBLISH . '/{id}', [ProductPublishedController::class, 'update'])
        ->name(AppConstants::ROUTE_NAME_UPDATE_PRODUCT_PUBLISH);

    Route::delete(AppConstants::ROUTE_PRODUCT_PUBLISH . '/{id}', [ProductPublishedController::class, 'destroy'])
        ->name(AppConstants::ROUTE_NAME_DELETE_PRODUCT_PUBLISH);

    Route::get(AppConstants::ROUTE_PRODUCT_PUBLISH . '/{id}', [ProductPublishedController::class, 'show'])
        ->name(AppConstants::ROUTE_NAME_GET_PUBLISH_BY_ID);
});
