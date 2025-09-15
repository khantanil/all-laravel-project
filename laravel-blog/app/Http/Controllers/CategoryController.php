<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

      public function show(string $id)
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
        ], [
            'name.required' => 'Please enter a category name.',
            'name.unique' => 'This category name is already exist.',
        ]);

        Category::create([
            'name' => $request->name,
            // slug is auto-generated in model
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'Please enter a category name.',
            'name.unique' => 'This category name is already in use.',
        ]);

        $category->update([
            'name' => $request->name,
            // slug is auto-generated in model
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
