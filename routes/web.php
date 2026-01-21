<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskEditController;

// ----------------- GUEST ROUTES -----------------
Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    // Login
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
});

// ----------------- AUTHENTICATED ROUTES -----------------
Route::middleware('auth')->group(function () {
    // Dashboard (shows tasks)
    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');

    // Add a new task
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

    // Delete a task
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Edit & Update task using separate controller
    Route::get('/tasks/{task}/edit', [TaskEditController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskEditController::class, 'update'])->name('tasks.update');

    // Logout
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
});

// ----------------- DEFAULT ROUTE -----------------
Route::get('/', function () {
    return redirect()->route('dashboard');
});
