<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::with(['category', 'tags']) // eager load both relationships
            ->paginate();

        return view('blogs.index', compact('blogs'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('blogs.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title'       => 'required|string|max:255',
        'content'     => 'required|string',
        'author'      => 'required|string|max:100',
        'category_id' => 'required|exists:categories,id',
        'tags'        => 'required|array',
        'tags.*'      => 'exists:tags,id',
        'status'      => 'required|in:active,inactive',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:3000',
    ]);

    if ($validator->fails()) {
        // If AJAX, return JSON 422. If not, redirect back with errors.
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }
        return back()->withErrors($validator)->withInput();
    }

    $data = $validator->validated();
    $attrs = collect($data)->only(['title','content','author','category_id','status'])->toArray();

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads', $filename, 'public');
        $attrs['image'] = $path;
    }

    $blog = Blog::create($attrs);
    $blog->tags()->sync($data['tags'] ?? []);

    if ($request->expectsJson()) {
        return response()->json([
            'success'      => true,
            'message'      => 'Blog created successfully.',
            'redirect_url' => route('blogs.index'),
        ], 201);
    }
    return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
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
    public function edit(Blog $blog)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('blogs.edit', compact('blog', 'categories', 'tags'));
    }


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Blog $blog)
{
    $validator = Validator::make($request->all(), [
        'title'       => ['required','string','max:255'],
        'content'     => ['required','string'],
        'author'      => ['required','string','max:100'],
        'category_id' => ['required','exists:categories,id'],
        'tags'        => ['required','array'],
        'tags.*'      => ['exists:tags,id'],
        'status'      => ['required','in:active,inactive'],
        'image'       => ['nullable','image','mimes:jpeg,png,jpg,gif','max:3000'],
    ]);

    if ($validator->fails()) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }
        return back()->withErrors($validator)->withInput();
    }

    $data  = $validator->validated();
    $attrs = collect($data)->only(['title','content','author','category_id','status'])->toArray();

    // If a new image is uploaded, store it (optionally delete old)
    if ($request->hasFile('image')) {
        $file     = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();
        $path     = $file->storeAs('uploads', $filename, 'public');

        // optional: delete old image if you want
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $attrs['image'] = $path;
    }

    $blog->update($attrs);
    $blog->tags()->sync($data['tags'] ?? []);

    if ($request->expectsJson()) {
        // Flash for the index page banner (works even with JS redirect)
        session()->flash('success', 'Blog updated successfully.');
        return response()->json([
            'success'      => true,
            'message'      => 'Blog updated successfully.',
            'redirect_url' => route('blogs.index'), 
        ]);
    }

    return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blog deleted.');
    }
}
