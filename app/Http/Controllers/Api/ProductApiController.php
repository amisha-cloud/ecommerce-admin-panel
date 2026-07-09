<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductApiController extends Controller
{
   //to fetch all 
    public function index()
    {
        $products = Product::all();

        return response()->json($products, 200);
    }
//to store
public function store(ProductRequest $request)
{
    $product = Product::create($request->validated());

    return response()->json([
        'message' => 'Product created successfully.',
        'data' => $product
    ], 201);
}

//to get by id
public function show($id)
{
    $product = Product::with(['category', 'brand'])->find($id);

    if (!$product) {
        return response()->json([
            'message' => 'Product not found.'
        ], 404);
    }

    return response()->json([
        'message' => 'Product fetched successfully.',
        'data' => $product
    ], 200);
}

public function update(UpdateProductRequest $request, $id)
{
    // Find the product
    $product = Product::find($id);

    // Check if product exists
    if (!$product) {
        return response()->json([
            'message' => 'Product not found.'
        ], 404);
    }

    // Update the product
    $product->update($request->validated());

    // Return response
    return response()->json([
        'message' => 'Product updated successfully.',
        'data' => $product
    ], 200);
}


// public function show($id)
// {
//     dd($id);
// }

}