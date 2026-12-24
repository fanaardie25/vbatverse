<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->controller(AccountController::class)->group(function () {
    Route::view('/', 'account.login')->name('home');
    Route::view('/login', 'account.login')->name('login');
    Route::post('/login', 'login')->middleware('throttle:5,1,login');
    Route::view('/register', 'account.register')->name('register');
    Route::post('/register', 'register')->middleware('throttle:5,1,register');
    Route::view('/forgot-password', 'account.forgot')->name('password.request');
    Route::post('/forgot-password', 'forgot')->middleware('throttle:5,1,forgot')->name('password.email');
    Route::get('/reset-password/{token}', 'resetForm')->name('password.reset');
    Route::post('/reset-password', 'reset')->middleware('throttle:5,1,reset')->name('password.update');
});

Route::middleware('auth')->controller(AccountController::class)->group(function () {
    Route::get('/profile', 'profile')->name('profile');
    Route::patch('/profile', 'update')->middleware('throttle:10,1,profile')->name('profile.update');
    Route::post('/logout', 'logout')->name('logout');
});

Route::get('/rewards', [RewardController::class, 'index'])->middleware('auth')->name('rewards.index');
Route::get('/leaderboard', [RewardController::class, 'leaderboard'])->name('leaderboard');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::controller(CourseController::class)->prefix('courses/{course:slug}')->name('courses.')->group(function () {
    Route::get('/', 'show')->name('show');
    Route::post('/enroll', 'enroll')->middleware('auth')->name('enroll');
    Route::get('/continue', 'resume')->middleware('auth')->name('continue');
    Route::get('/lessons/{lesson}', 'lesson')->middleware('auth')->name('lesson');
});
