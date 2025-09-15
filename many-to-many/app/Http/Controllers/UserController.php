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
        // $user = User::with('roles')->get(); // Fetch users with their roles

        $user = User::find(4); // Example to find a user by ID
        $roles = $user->roles; // Get roles of the user
        return $roles;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::find(2); 
        // $user->roles()->attach(1); // Attach role with ID 1 to the user
        // $user->roles()->detach(1); // Detach role with ID 1 from the user
        $user->roles()->sync([2, 3]); // Sync roles with IDs 2 and 3 for the user

        // return 'Role detached successfully';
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
        //
    }
}
