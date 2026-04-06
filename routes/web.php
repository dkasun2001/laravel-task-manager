<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Show all tasks (LIST)
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

// Show form to create task
Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');

// Store new task
Route::post('/tasks/store', [TaskController::class, 'store'])->name('tasks.store');

// Show edit form
Route::get('/tasks/edit/{id}', [TaskController::class, 'edit'])->name('tasks.edit');

// Update task
Route::put('/tasks/update/{id}', [TaskController::class, 'update'])->name('tasks.update');

// Delete task
Route::delete('/tasks/delete/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');