<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
  //to get all the products 
//     public function index()
// {
//     $products = Product::with(['category', 'brand'])->get();

//     return view('catalog.products.index', compact('products'));
// }

// public function index(Request $request)
// {
//     $search = $request->search;

//     $products = Product::with(['category', 'brand'])

//         ->when($search, function ($query) use ($search) {

//             $query->where('name', 'like', '%' . $search . '%');

//         })

//         ->get();

//     return view('catalog.products.index', compact('products', 'search'));
// }

public function index(Request $request)
{
    $search = $request->search;

    $products = Product::with(['category', 'brand'])
        ->when($search, function ($query) use ($search) {

            $query->where('name', 'like', '%' . $search . '%');

        })
        ->paginate(10);

    return view('catalog.products.index', compact('products', 'search'));
}


//creating
   public function create()
{
    $categories = Category::all();
    $brands = Brand::all();

    return view('catalog.products.create', compact('categories', 'brands'));
}




//storing data
public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required',
        'brand_id' => 'required',
        'name' => 'required|max:255',
        'slug' => 'required|unique:products,slug',
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imageName = null;

    if ($request->hasFile('image')) {

        $image = $request->file('image');

        $imageName = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('uploads/products'), $imageName);
    }

    Product::create([
        'category_id' => $request->category_id,
        'brand_id' => $request->brand_id,
        'name' => $request->name,
        'slug' => $request->slug,
        'price' => $request->price,
        'quantity' => $request->quantity,
        'description' => $request->description,
        'image' => $imageName,
        'status' => $request->has('status'),
    ]);

    return redirect()->route('products.index')
                     ->with('success', 'Product added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
{
    $categories = Category::all();
    $brands = Brand::all();

    return view(
        'catalog.products.edit',
        compact('product', 'categories', 'brands')
    );
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
{
    $request->validate([
        'category_id' => 'required',
        'brand_id' => 'required',
        'name' => 'required|max:255',
        'slug' => 'required|unique:products,slug,' . $product->id,
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imageName = $product->image;

    if ($request->hasFile('image')) {

        // Delete old image
        if ($product->image &&
            file_exists(public_path('uploads/products/' . $product->image))) {

            unlink(public_path('uploads/products/' . $product->image));
        }

        // Upload new image
        $image = $request->file('image');

        $imageName = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('uploads/products'), $imageName);
    }

    $product->update([
        'category_id' => $request->category_id,
        'brand_id' => $request->brand_id,
        'name' => $request->name,
        'slug' => $request->slug,
        'price' => $request->price,
        'quantity' => $request->quantity,
        'description' => $request->description,
        'image' => $imageName,
        'status' => $request->has('status'),
    ]);

    return redirect()->route('products.index')
                     ->with('success', 'Product updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Product $product)
{
    // Delete image if exists
    if ($product->image &&
        file_exists(public_path('uploads/products/' . $product->image))) {

        unlink(public_path('uploads/products/' . $product->image));
    }

    // Delete product
    $product->delete();

    return redirect()->route('products.index')
                     ->with('success', 'Product deleted successfully.');
}
}
