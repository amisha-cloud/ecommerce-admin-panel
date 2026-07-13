<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard Cards
        $totalCategories = Category::count();
        $totalBrands = Brand::count();
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 1)->count();

        // Recent Products
        $recentProducts = Product::latest()->take(5)->get();

        // Pie Chart (Products by Category)
        $categories = Category::withCount('products')->get();

        $categoryLabels = $categories->pluck('name');
        $categoryData = $categories->pluck('products_count');

        // Bar Chart (Products by Brand)
        $brands = Brand::withCount('products')->get();

        $brandLabels = $brands->pluck('name');
        $brandData = $brands->pluck('products_count');

        return view('dashboard.index', compact(
            'totalCategories',
            'totalBrands',
            'totalProducts',
            'activeProducts',
            'recentProducts',
            'categoryLabels',
            'categoryData',
            'brandLabels',
            'brandData'
        ));
    }
}