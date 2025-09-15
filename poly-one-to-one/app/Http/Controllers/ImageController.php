<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Creating a user and a post with associated images
        $user = User::create(['name' => 'Jeet']);
        $user->image()->create(['url' => 'images/jeet.jpg']);

        $post = Post::create(['title' => 'My Second Post','description' => 'This is my second post']);
        $post->image()->create(['url' => 'images/jeetpost1.jpg']);

        return 'Images created for user and post.';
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
    public function show(string $id)
    {
        $user = User::with('image')->first();
        $post = Post::with('image')->first();

          return response()->json([
            'user' => $user->name,
            'user_image' => $user->image->url,
            'post_title' => $post->title,
            'post_description' => $post->description,
            'post_image' => $post->image->url
        ]);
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
