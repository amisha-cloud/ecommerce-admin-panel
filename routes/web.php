<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::prefix('catalog')->group(function () {

    Route::get('categories/export', [CategoryController::class, 'export'])
     ->name('categories.export');

     Route::post('categories/import', [CategoryController::class, 'import'])
     ->name('categories.import');

    Route::resource('categories', CategoryController::class);

    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
});