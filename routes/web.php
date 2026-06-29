<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', [ProjectController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index']);

    Route::get('/projects', [ProjectController::class, 'projects']);

    Route::get('/projects/create', [ProjectController::class, 'create']);

    Route::post('/projects', [ProjectController::class, 'store']);

    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit']);

    Route::put('/projects/{project}', [ProjectController::class, 'update']);

    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

    // Contoh di dalam routes/web.php
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin');

    // Contoh jika Anda menggunakan Resource Controller
    Route::resource('projects', App\Http\Controllers\ProjectController::class);

    // ATAU jika Anda mendefinisikan route secara manual:
    Route::get('/projects', [App\Http\Controllers\ProjectController::class, 'index'])->name('projects.index');
});