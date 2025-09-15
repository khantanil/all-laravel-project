<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function showStudent(){
        $students = DB::table('students')
                        ->join('cities','students.city','=','cities.id')
                        ->select('students.*','cities.city_name')
                        ->get();
        return view('welcome',compact('students'));

    }
}
