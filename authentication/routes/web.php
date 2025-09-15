<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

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

Route::get('/register', [UserController::class, 'showRegister'])->name('register');
Route::post('/registerSave', [UserController::class, 'register'])->name('registerSave');


Route::get('/login', [UserController::class, 'showLogin'])->name('login');
Route::post('/loginMatch', [UserController::class, 'login'])->name('loginMatch');

Route::get('/dashboard', [UserController::class, 'dashboardPage'])->name('dashboard');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');





