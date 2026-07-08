<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    // Display all brands
    public function index()
    {
        $brands = Brand::all();

        return view('catalog.brands.index', compact('brands'));
    }

    // Show create form
    public function create()
    {
        return view('catalog.brands.create');
    }

    // Store brand
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:brands,slug',
            'description' => 'nullable',
        ]);

        Brand::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('brands.index')
                         ->with('success', 'Brand created successfully.');
    }

    // Show edit form
    public function edit(Brand $brand)
    {
        return view('catalog.brands.edit', compact('brand'));
    }

    // Update brand
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:brands,slug,' . $brand->id,
            'description' => 'nullable',
        ]);

        $brand->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('brands.index')
                         ->with('success', 'Brand updated successfully.');
    }

    // Delete brand
    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('brands.index')
                         ->with('success', 'Brand deleted successfully.');
    }
}