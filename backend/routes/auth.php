<?php

use App\Constants\AppConstants;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\TokenMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post(AppConstants::ROUTE_LOGIN, [AuthController::class, 'login'])
    ->name(AppConstants::ROUTE_NAME_LOGIN);

Route::post(AppConstants::ROUTE_REGISTER, [AuthController::class, 'register'])
    ->name(AppConstants::ROUTE_NAME_REGISTER);

Route::post(AppConstants::ROUTE_LOGOUT, [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name(AppConstants::ROUTE_NAME_LOGOUT);

Route::get('/user', function (Request $request) {
   try {
    return $request->user();
   } catch (Exception $e) {
    throw $e;
   }
})->middleware('auth:sanctum');
