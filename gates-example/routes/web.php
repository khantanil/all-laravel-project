<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', [UserController::class, 'loginPage'])->name('home');

Route::post('/login', [UserController::class, 'login'])->name('login');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/dashboard', [UserController::class, 'dashboardPage'])->name('dashboard')->middleware('can:isAdmin');

Route::get('/profile', [UserController::class, 'ViewProfile'])->name('profile.show');

Route::get('/post', [UserController::class, 'ViewPost'])->name('post.show');


?>