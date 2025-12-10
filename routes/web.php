<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('signup',[UserController::Class,'signup'])->name('signup');
Route::get('login',[UserController::Class,'login'])->name('login');
Route::post('signup',[UserController::class,'signupcheck'])->name('signupcheck');
Route::post('login',[UserController::class,'logincheck'])->name('logincheck');

Route::middleware('auth')->group(function(){
    Route::get('dashboard',[UserController::class,'userdashboard'])->name('dashboard');
    Route::get('logout',[UserController::class,'logout'])->name('logout');
});