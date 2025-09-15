<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', 'UserController@showUser')->name('showUser');
Route::get('/user/{id}', 'UserController@showSingleUser')->name('view.users');
Route::post('/add', 'UserController@addUser')->name('add.users');
Route::post('/update-user/{id}', 'UserController@updateUser')->name('update.users'); 
Route::get('/delete/{id}', 'UserController@deleteUser')->name('delete.users');
