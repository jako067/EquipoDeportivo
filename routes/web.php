<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', IndexController::class)->name('index');
Route::post('login', [LoginController::class, 'login'])->name('login');


// A la siguiente ruta solo se puede acceder si se es un usuario logueado
Route::get('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// A la siguiente ruta solo se puede acceder si se es un usuario logueado
Route::get('account', [UserController::class, 'account'])->name('users.account')->middleware('auth');


// A la siguiente ruta solo se puede acceder si se es un usuario logueado y que tenga el rol 'vip'
Route::get('sales', SalesController::class)->name('sales')
->middleware('auth');

// A la siguiente ruta solo se puede acceder si se es un usuario logueado y que tenga el rol admin
Route::resource('users', UserController::class)->middleware('isAdmin')->middleware('isAdmin');
