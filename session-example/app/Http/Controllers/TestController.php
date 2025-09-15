<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $value = session()->all();
        echo "<pre>";
        print_r($value);
        echo "</pre>";

        // $value = session()->get('name', 'Guest');
        // $value = session('name', 'Guest');
        // echo "Hello, " . $value;

        if (session()->has('name')) {
            $value = session()->get('name');
            echo "Session is set: " . $value;
        } else {
            echo "Session is not set name key does not exist";
        }
    }



    public function setSession()
    {
        session(['name' => 'John Doe']);
        session()->put('email', 'test123@gmail.com');
        session()->regenerate();
        return redirect('/')->with('message', 'Session data set successfully');
    }

    public function deleteSession()
    {
        session()->forget(['name', 'email']);
        // session()->flush(); // This will clear all session data
        return redirect('/')->with('message', 'Session data deleted successfully');
    }
}
