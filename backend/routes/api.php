<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MoleculeController;
use App\Http\Controllers\ProductDraftController;
use App\Http\Controllers\ProductPublishedController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::resource('product-drafts',ProductDraftController::class);
Route::resource('product-published',ProductPublishedController::class);
Route::resource('category',CategoryController::class);
Route::resource('molecule',MoleculeController::class);
