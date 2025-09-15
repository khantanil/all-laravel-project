<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function loginPage()
    {
        if (Auth::id()) {
            return redirect()->route('dashboard');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }

        return redirect()->back();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    public function dashboardPage()
    {
        // 1. Using Gate to check if the user is an admin
        // Gate::authorize('isAdmin');
        return view('dashboard');

        // 2. Using Gate to conditionally render the dashboard
        // if(Gate::allows('isAdmin')) {
        //      return view('dashboard');
        // }else {
        //     return "You do not have access to the Admin Dashboard";
        // }
        
    }

    public function ViewProfile()
    {
        return view('profile');
    }

    public function ViewPost()
    {
        return view('posts');
    }
}
