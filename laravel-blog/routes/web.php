<?php
// namespace App\Http\Controllers\Frontend;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\ContactController;



Route::get('/', function () {
    return view('frontend.index');
});

Route::get('/register',[AuthController::class,'showRegisterForm'])->name('register');
Route::post('/register/store',[AuthController::class,'register'])->name('register.store');

Route::get('/login',[AuthController::class,'showLoginForm'])->name('login');
Route::post('/login/store',[AuthController::class,'login'])->name('login.store');

Route::get('/dashboard',[AuthController::class,'dashboard'])->name('dashboard');

Route::get('/logout',[AuthController::class,'logout'])->name('logout');

// Show forget password form
Route::get('/forget-password', [AuthController::class, 'showForgetPasswordForm'])->name('auth.forgetpassword');

// Submit forget password form
Route::post('/forget-password/store', [AuthController::class, 'submitForgetPasswordForm'])->name('auth.submitforgetpassword');

// Show reset password form
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('auth.resetpassword');

// Submit reset password form
Route::post('/reset-password', [AuthController::class, 'submitResetForm'])->name('auth.resetpassword.store');

Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);
    Route::resource('blogs', BlogController::class);
    Route::get('/contact-detail', [ContactController::class, 'index'])->name('contact.index');

});

Route::get('/contact-form', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact-form', [ContactController::class, 'store'])->name('contact.store');
// Route::get('/admin/contacts/{contact}', [ContactController::class, 'show'])->name('contact.show');
// Route::delete('/admin/contacts/{contact}', [ContactController::class, 'destroy'])->name('contact.destroy');
Route::resource('news',NewsController::class);
Route::get('/news', [NewsController::class, 'index'])->name('front.news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('front.news.show');
Route::resource('home',HomeController::class);



