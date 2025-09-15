<?php

namespace App\Http\Controllers;

use App\Student;
use App\Contact;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $students = Student::with('contact')->find(2); // Here contact is a function name in Student model

        // $students = Student::withWhereHas('contact',function($query) {
        //     $query->where('city', 'Delhi'); // Filtering contacts by city
        // })->get(); // Fetching all students with contacts in Delhi

        return $students;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    // Add a method to create a student and their contact
    public function create()
    {
        // Create student
        $student = Student::create([
            'name' => 'John Cena',
            'age' => 25,
            'gender' => 'M'
        ]);
        $student->contact()->create([
            'phone' => '1234567890',
            'email' => 'johncena123@gmail.com',
            'address' => '123 Main St',
            'city' => 'Delhi'
        ]);
        return 'Student and contact created successfully';
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
