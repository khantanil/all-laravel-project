<?php

use App\Http\Controllers\UserController;
use App\Livewire\Registration;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::view('/register', 'registrationform');
// Route::view('/userlist', 'userlist')->name('users.list');

Route::get('/uploadimage', function () {
    return view('photoupload');
});

Route::get('/searchuser', function () {
    return view('searchuser');
});

Route::get('/userlist',[UserController::class,'userlist']);
