<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\WorkoutPlanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => Auth::check() ? redirect('/dashboard') : view('landing'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/my-workouts', [WorkoutPlanController::class, 'index'])->name('workouts.index');
    Route::post('/my-workouts', [WorkoutPlanController::class, 'store'])->name('workouts.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
