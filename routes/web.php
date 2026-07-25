<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    //return view('welcome');
    return view('home');
})->name('home');

Route::resource('projects', ProjectController::class)->except(['show']);

Route::post('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
Route::resource('tasks', TaskController::class)->except(['show']);