<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables as Datatable;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        if (request()->ajax()) {
            return Datatable::of($categories)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm editBtn" data-id="' . $row->id . '">Edit</a>';
                    $btn .= ' <a href="javascript:void(0)" class="delete btn btn-danger btn-sm deleteBtn" data-id="' . $row->id . '">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('categories.create', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
{
    // Common validation rules
    $rules = [
        'categoryName' => 'required|string|min:2|max:255',
        'categorytype' => 'required|string|max:255',
    ];

    if ($request->categoryId) {
        // Updating existing category
        $category = Category::find($request->categoryId);
        if (!$category) {
            abort(404);
        }

        $request->validate($rules);

        $category->update([
            'name' => $request->categoryName,
            'type' => $request->categorytype,
        ]);

        return response()->json(['success' => 'Category updated successfully.']);
    } else {
        // Creating new category
        $request->validate($rules);

        Category::create([
            'name' => $request->categoryName,
            'type' => $request->categorytype,
        ]);

        return response()->json(['success' => 'Category created successfully.']);
    }
}


    public function edit($id)
    {
        $category = Category::find($id);
        if ($category) {
            return response()->json(['category' => $category]);
        } else {
            return response()->json(['error' => 'Category not found.'], 404);
        }
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->delete();
            return response()->json(['success' => 'Category deleted successfully.']);
        } else {
            return response()->json(['error' => 'Category not found.'], 404);
        }
    }
}
