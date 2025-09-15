<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::view('/hello', 'hello');


// Route with a parameter
Route::get('/post/{id?}', function ($id = null) {
    if ($id) {
        return "Post ID: " . $id;
    } else {
        return "No Post ID provided";
    }
})->where('id', '[0-9]+');


// Named route
Route::get('/about', function () {
    return view('about');
})->name('aboutpage');


// Grouping of routes
Route::prefix('admin')->group(function () {
    Route::get('/login', function () {
        return view('admin.login');
    });

    Route::get('/register', function () {
        return view('admin.register');
    });

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });
});

Route::fallback(function () {
    return "<h1>404 - Page Not Found</h1>";
});


// example of using include directive
Route::get('/profile', function () {
    return view('main.profile');
});

// example of using yeild,section directive
Route::get('/master', function () {
    return view('master.home');
});

// example of using yeild,section directive
Route::get('/home', function () {
    return view('home');
});


// Example of passing data from route to view
Route::get('/user', function () {
    $user = 'Anil Khant';
    $city = 'Delhi';
    // return view('user',['name'=> $user,'city'=>$city]);

    return view('user')
        ->with('name', $user)
        ->with('city', $city);
});


// Example of controller

// Route::get('/page', [PageController::class,'showUser'])->name('page');

Route::get('/page', 'PageController@showUser')->name('page');
Route::get('/page2', 'PageController@showUser2')->name('page2');
Route::get('/page3/{id}', 'PageController@showUser3')->name('page3');


// Example of group controller
// Route::controller(PageController::class)->group(function () {
//     Route::get('/page', 'showUser')->name('page');
//     Route::get('/page2', 'showUser2')->name('page2');
//     Route::get('/page3/{id}', 'showUser3')->name('page3');
// });
