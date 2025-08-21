<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [loginController::class, 'showLoginForm'])->name('login'); // Show login form
Route::post('/', [loginController::class, 'login']); // Handle login

Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); // Handle logout
Route::post('/register', [RegisterController::class, 'register'])->name('register');


Route::middleware(['auth'])->group(function () {
   
   



    //   Route::get('/dashboard', [MediaController::class, 'index'])->name('media.index');
  Route::post('/media/check-duplicates', [MediaController::class, 'checkDuplicates'])->name('media.check-duplicates');
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');

    // Route::get('/media/{id}', [MediaController::class, 'show'])->name('media.show');




Route::get('/dashboard', [MediaController::class, 'getUserMedia'])
     ->name('media.getUserMedia');




}); 