<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TempController;

Route::get('/', [TempController::class,'index']);
Route::get('/about', [TempController::class,'about']);
Route::get('/contact', [TempController::class,'contact']);

Route::resource('students', StudentController::class);

// Status Update Route
Route::patch('/students/{student}/status', [StudentController::class, 'updateStatus'])->name('students.updateStatus');
