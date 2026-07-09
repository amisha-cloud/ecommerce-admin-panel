<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryApiController extends Controller
{
//to fetch all
    public function index()
    {
        $categories = Category::all();

        return response()->json($categories, 200);
    }

//search api
   public function search(Request $request)
{
    $keyword = $request->keyword;

    // $categories = Category::where('name', 'like', '%' . $keyword . '%')
    //                 ->get();

    $categories = Category::where('name', 'like', '%' . $request->keyword . '%')
    ->orWhere('description', 'like', '%' . $request->keyword . '%')
    ->orWhere('status', 'like', '%' . $request->keyword . '%')
    ->get();

    return response()->json($categories);
}
}
