<?php

use App\Http\Controllers\AuthController;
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

Route::get('/register',[AuthController::class,'showRegisterForm'])->name('register');
Route::post('/register/store',[AuthController::class,'register'])->name('register.store');

Route::get('/login',[AuthController::class,'showLoginForm'])->name('login');
Route::post('/login/store',[AuthController::class,'login'])->name('login.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

Route::get('/logout',[AuthController::class,'logout'])->name('logout');

// Show forget password form
Route::get('/forget-password', [AuthController::class, 'showForgetPasswordForm'])->name('auth.forgetpassword');

// Submit forget password form
Route::post('/forget-password/store', [AuthController::class, 'submitForgetPasswordForm'])->name('auth.submitforgetpassword');

// Show reset password form
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('auth.resetpassword');

// Submit reset password form
Route::post('/reset-password', [AuthController::class, 'submitResetForm'])->name('auth.resetpassword.store');
