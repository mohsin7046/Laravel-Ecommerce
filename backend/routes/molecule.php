<?php

use App\Constants\AppConstants;
use App\Http\Controllers\MoleculeController;
use App\Http\Middleware\TokenMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    Route::post(AppConstants::ROUTE_MOLECULE, [MoleculeController::class, 'store'])
        ->name(AppConstants::ROUTE_NAME_CREATE_MOLECULE);

    Route::put(AppConstants::ROUTE_MOLECULE . '/{id}', [MoleculeController::class, 'update'])
        ->name(AppConstants::ROUTE_NAME_UPDATE_MOLECULE);

    Route::delete(AppConstants::ROUTE_MOLECULE . '/{id}', [MoleculeController::class, 'destroy'])
        ->name(AppConstants::ROUTE_NAME_DELETE_MOLECULE);

    Route::get(AppConstants::ROUTE_MOLECULE . '/{id}', [MoleculeController::class, 'show'])
        ->name(AppConstants::ROUTE_NAME_GET_MOLECULE_BY_ID);

    Route::get(AppConstants::ROUTE_MOLECULE, [MoleculeController::class, 'index'])
        ->name(AppConstants::ROUTE_NAME_GET_MOLECULE);
});
