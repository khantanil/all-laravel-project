<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Student;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show(){
        $contacts = Contact::with('student')->get(); // Fetching all contacts with their associated students
        return $contacts; 
    }
}
