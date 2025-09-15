<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Latest 2 posts for the big cards
        $secondary = Blog::with(['category', 'tags'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();

        // Right sidebar - latest 4 posts
        $topStories = Blog::with('category')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $latestPosts = Blog::with('category')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->take(6) // Take the first 6 posts
            ->get();

        return view('frontend.news.index', compact('secondary', 'topStories', 'latestPosts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
{
    // Fetch the blog post using the slug
    $post = Blog::with(['category', 'tags'])
        ->where('slug', $slug)
        ->firstOrFail();  // If no post is found, it'll throw a 404 error.

    // Return the view with the post data
    return view('frontend.news.show', compact('post'));
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
