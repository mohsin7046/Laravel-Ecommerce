<?php
use App\Constants\AppConstants;
use App\Http\Controllers\ProductDraftController;
use App\Http\Middleware\TokenMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get(AppConstants::ROUTE_PRODUCT_DRAFT, [ProductDraftController::class, 'index'])
        ->name(AppConstants::ROUTE_NAME_GET_DRAFT);

    Route::post(AppConstants::ROUTE_PRODUCT_DRAFT, [ProductDraftController::class, 'store'])
        ->name(AppConstants::ROUTE_NAME_CREATE_DRAFT);

    Route::put(AppConstants::ROUTE_PRODUCT_DRAFT . '/{id}', [ProductDraftController::class, 'update'])
        ->name(AppConstants::ROUTE_NAME_UPDATE_DRAFT);

    Route::delete(AppConstants::ROUTE_PRODUCT_DRAFT . '/{id}', [ProductDraftController::class, 'destroy'])
        ->name(AppConstants::ROUTE_NAME_DELETE_DRAFT);

    Route::get(AppConstants::ROUTE_PRODUCT_DRAFT . '/{id}', [ProductDraftController::class, 'show'])
        ->name(AppConstants::ROUTE_NAME_GET_DRAFT_BY_ID);
});
