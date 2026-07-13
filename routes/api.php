<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\AuthController;


//Category api
Route::get('/categories/search', [CategoryApiController::class, 'search']);
Route::get('/categories', [CategoryApiController::class, 'index']);


//product api
Route::get('/products', [ProductApiController::class, 'index']);
Route::post('/products', [ProductApiController::class, 'store']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);
Route::put('/products/{id}', [ProductApiController::class, 'update']);


//Authentication api
Route::post('/register', [AuthController::class, 'register']);