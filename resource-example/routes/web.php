<?php
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });


Route::resource('users','UserController');

// Route::resource('users','UserController')->only(['create','update','show']); // use only some specific methods

// Example of nested controller
Route::resource('users.comment','CommentController');


