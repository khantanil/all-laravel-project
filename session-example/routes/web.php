<?php

use PHPUnit\Event\Code\Test;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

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

Route::get('/', [TestController::class , 'index']);

Route::get('/set-session', [TestController::class, 'setSession']); 

Route::get('/delete-session', [TestController::class, 'deleteSession']); 

