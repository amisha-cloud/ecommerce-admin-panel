<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Exports\CategoriesExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CategoriesImport;


class CategoryController extends Controller
{

    //Display all categories
//     public function index()
// {
//     $categories = Category::all();

//     return view('catalog.categories.index', compact('categories'));
// }


public function index(Request $request)
{
    $search = $request->search;

    $categories = Category::when($search, function ($query) use ($search) {

            $query->where('name', 'like', '%' . $search . '%');

        })
        ->paginate(5);

    return view('catalog.categories.index', compact('categories', 'search'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('catalog.categories.create');
    }

    
    //Save the new category into the database
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|max:255',
        'description' => 'nullable',
    ]);

    Category::create([
        'name' => $request->name,
        'description' => $request->description,
        'status' => $request->has('status'),
    ]);
   return redirect()->route('categories.index')
                 ->with('success', 'Category created successfully.');
}

    
    //edit
   public function edit(Category $category)
{
    return view('catalog.categories.edit', compact('category'));
}
    
    //update
    public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required|max:255',
        'description' => 'nullable',
    ]);

    $category->update([
        'name' => $request->name,
        'description' => $request->description,
        'status' => $request->has('status'),
    ]);

    return redirect()->route('categories.index')
                     ->with('success', 'Category updated successfully.');
}

    //delete

    public function destroy(Category $category)
{
    $category->delete();

    return redirect()->route('categories.index')
                     ->with('success', 'Category deleted successfully.');
}

public function export()
{
    return Excel::download(new CategoriesExport, 'categories.xlsx');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls'
    ]);

    Excel::import(new CategoriesImport, $request->file('file'));

    return redirect()->route('categories.index')
                     ->with('success', 'Categories imported successfully.');
}


}
