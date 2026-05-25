<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Rute untuk halaman utama dan fitur tugas
Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
Route::get('/history', [TaskController::class, 'history'])->name('tasks.history');
Route::get('/report', [TaskController::class, 'report'])->name('tasks.report');
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');