<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;

Route::resource('tasks', TaskController::class);

// Route default (homepage) bisa diarahkan ke daftar tasks
Route::get('/', [TaskController::class, 'index']);