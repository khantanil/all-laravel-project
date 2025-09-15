<?php

use Illuminate\Support\Facades\Route;

// Show the form
Route::view('/', 'adduser'); 

// Handle form submission
Route::post('/add', 'UserController@addUser')->name('addUser');
