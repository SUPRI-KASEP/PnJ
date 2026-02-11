<?php

use App\Http\Controllers\AdminCon;
use App\Http\Controllers\ApplicantCon;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecruitmenCon;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::middleware(['auth', 'role:admin'])->group(function (){
    Route::get('/admin/dashboard', [AdminCon::class, 'index'])->name('admin.dashboard');
});

Route::middleware(['auth', 'role:recruitment'])->group(function (){
    Route::get('/recruitment/dashboard', [RecruitmenCon::class, 'index'])->name('recruitment.dashboard');
});

Route::middleware(['auth', 'role:applicant'])->group(function (){
    Route::get('/applicant/dashboard', [ApplicantCon::class, 'index'])->name('applicant.dashboard');
});