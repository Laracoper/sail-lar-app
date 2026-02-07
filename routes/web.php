<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('about', [HomeController::class, 'about'])->name('about');

// Route::get('/profile', function () {
//     // Only authenticated users may access this route...
// })->middleware('auth.basic');

Route::get('login',[AuthenticatedSessionController::class,'create'])->name('login');

Route::post('login',[AuthenticatedSessionController::class,'store'])->name('login.store');

Route::get('register',[RegisteredUserController::class,'create'])->name('register');

Route::post('register',[RegisteredUserController::class,'store'])->name('register.store');

Route::post('logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');

Route::get('secret',function(){
    return view('secret');
})->middleware('auth');