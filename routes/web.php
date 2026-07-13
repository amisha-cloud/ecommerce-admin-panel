<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthViewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/register', [AuthViewController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthViewController::class, 'register'])->name('register.store');

Route::get('/login', [AuthViewController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthViewController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthViewController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {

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
    //Orders module
    Route::resource('orders', OrderController::class);

});