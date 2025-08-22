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





  Route::post('/media/check-duplicates', [MediaController::class, 'checkDuplicates'])->name('media.check-duplicates');
  Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');



  Route::view('/uploading', 'mediaupload');


  Route::get('/dashboard', [MediaController::class, 'getUserMedia'])
    ->name('media.index');

  // routes/web.php
  Route::get('/media/search', [MediaController::class, 'search'])->name('media.search');



  Route::delete('/media/{id}', [MediaController::class, 'destroy'])->name('delete.media');

  Route::post('/media/update/{id}', [MediaController::class, 'update'])
    ->name('media.update');

        Route::get('/profile', [profileController::class, 'send'])
        ->name('profile.view'); // View profile

    Route::post('/change-profile', [profi::class, 'updateProfile'])
        ->name('profile.change'); // Update profile info

    Route::post('/change-password', [profileController::class, 'updatePassword'])
        ->name('password.change'); // Change password

});