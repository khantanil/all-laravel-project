<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function addUser(Request $req){
        //  dd('Form submitted');

        
        $req->validate([
            'name'=>'required',
            'email'=> 'required|email',
            'age'=> 'required|numeric|min:18|max:70',
            'password'=> 'required|alpha_num|min:8',
            'state'=> 'required'
        ]);
        return $req->all();
        
        // return $req->only(['name','email']);
        // return $req->except(['name','email']);
        
    }



}
