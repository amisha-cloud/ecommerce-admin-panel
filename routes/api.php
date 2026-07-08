<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryApiController;

Route::get('/categories/search', [CategoryApiController::class, 'search']);