<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
         $totalBrands = Brand::count();
         $totalProducts =Brand ::count();

        return view('dashboard.index', compact('totalCategories', 'totalBrands','totalProducts'));
    }
}