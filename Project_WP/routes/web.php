<?php


use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');



// Route::get('/student/dashboard', [StudentDashboardController::class, 'index']);


// Route::get('/', function () {
//     return redirect('/student/dashboard');
// });

// Route::get('/my-courses', [CourseController::class, 'myCourses'])->name('courses.my');