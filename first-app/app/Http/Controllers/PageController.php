<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showUser()
    {
        return view('page');
    }

    public function showUser2()
    {
        return view('page2');
    }

    public function showUser3($id)
    {
        return view('page3', compact('id'));
    }
}
