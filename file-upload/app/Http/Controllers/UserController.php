<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::get();

        return view('file-upload', compact('users'));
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
        $file = $request->file('file');
        $request->validate([
            'file' => 'required|mimes:jpg,png,jpeg,gif,svg|max:3000',
        ]);

        $fileName = time() . '_' . $file->getClientOriginalName();
        // Store the file in the 'uploads' directory within the 'public' disk
        $path = $file->storeAs('uploads',$fileName, 'public');

        // Optionally, you can save the file path to the database or perform other actions here
        $user = User::create([
            'file_name' => $path
        ]);

        return redirect()->route('users.index')->with('success', 'File uploaded successfully');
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
    $user = User::findOrFail($id);

    // Delete the image file first
    $imagePath = public_path('storage/' . $user->file_name);
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Then delete the DB record
    $user->delete();

    return redirect()->route('users.index')->with('success', 'File deleted successfully');
}

}
