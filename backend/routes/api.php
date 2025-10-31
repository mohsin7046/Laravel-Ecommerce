<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MoleculeController;
use App\Http\Controllers\ProductDraftController;
use App\Http\Controllers\ProductPublishedController;
use App\Http\Middleware\TokenMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

Route::middleware([TokenMiddleware::class])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::resource('product-drafts', ProductDraftController::class);
    Route::resource('product-published', ProductPublishedController::class);
    Route::resource('category', CategoryController::class);
    Route::get('molecule/search', [MoleculeController::class, 'searchMolecule']);
    Route::resource('molecule', MoleculeController::class);
   
});
