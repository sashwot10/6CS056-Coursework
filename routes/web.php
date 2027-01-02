<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::view('/account', 'account')->name('account');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// "auth" must come first: it sends guests to login before "role" checks the user.
Route::view('/admin', 'admin')->middleware(['auth', 'role:admin'])->name('admin');
Route::view('/guide', 'guide')->middleware(['auth', 'role:guide,admin'])->name('guide');
