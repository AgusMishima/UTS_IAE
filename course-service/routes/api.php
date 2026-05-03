<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

// Pastikan baris ini ada
Route::get('/courses/{id}', [CourseController::class, 'show']);