<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\ModuleController;
<<<<<<< HEAD
=======
use App\Http\Controllers\Admin\CourseUserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
>>>>>>> upstream/main

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/classes', [ClassController::class, 'index'])
            ->name('classes.index');

        Route::post('/classes', [ClassController::class, 'store'])
            ->name('classes.store');

        Route::post('/enrollments', [ClassController::class, 'storeEnrollment'])
            ->name('enrollments.store');

        Route::post('/users', [ClassController::class, 'storeUser'])
            ->name('users.store');

        Route::get('/classes/{courseId}/modules', [ModuleController::class, 'index'])
            ->name('classes.modules.index');

        Route::post('/classes/{courseId}/modules', [ModuleController::class, 'store'])
            ->name('classes.modules.store');

        Route::put('/classes/{courseId}/modules/{moduleId}',[ModuleController::class, 'update'])
            ->name('classes.modules.update');

        Route::delete('/classes/{courseId}/modules/{moduleId}',[ModuleController::class, 'destroy'])
            ->name('classes.modules.destroy');

        Route::get('/classes/{courseId}/modules/manage', [ModuleController::class, 'manage'])
            ->name('classes.modules.manage');

        Route::get('/classes/{courseId}/users', [CourseUserController::class, 'index'])
            ->name('classes.users.index');

        Route::post('/classes/{courseId}/users', [CourseUserController::class, 'store'])
            ->name('classes.users.store');

        Route::delete('/classes/{courseId}/users/{userId}', [CourseUserController::class, 'destroy'])
            ->name('classes.users.destroy');

        Route::post('/enrollments', [ClassController::class, 'storeEnrollment'])
            ->name('enrollments.store');

        Route::post('/users', [ClassController::class, 'storeUser'])
            ->name('users.store');
    });
// Teacher routes
Route::middleware(['auth', 'teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'index'])
            ->name('dashboard');

        Route::post('/lectures', [TeacherController::class, 'storeLecture'])
            ->name('lectures.store');

        Route::post('/assignments', [TeacherController::class, 'storeAssignment'])
            ->name('assignments.store');

        Route::post('/forums', [TeacherController::class, 'storeForum'])
            ->name('forums.store');

        Route::post('/publications', [TeacherController::class, 'storePublication'])
            ->name('publications.store');

        Route::post('/submissions/{submission}/grade', [TeacherController::class, 'gradeSubmission'])
            ->name('submissions.grade');

        Route::post('/attendances', [TeacherController::class, 'storeAttendance'])
            ->name('attendances.store');

        Route::delete('/attendances/{attendance}', [TeacherController::class, 'destroyAttendance'])
            ->name('attendances.destroy');
    });

<<<<<<< HEAD
// Teacher routes
Route::middleware(['auth', 'teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'index'])
            ->name('dashboard');

        Route::post('/lectures', [TeacherController::class, 'storeLecture'])
            ->name('lectures.store');

        Route::post('/assignments', [TeacherController::class, 'storeAssignment'])
            ->name('assignments.store');

        Route::post('/forums', [TeacherController::class, 'storeForum'])
            ->name('forums.store');

        Route::post('/publications', [TeacherController::class, 'storePublication'])
            ->name('publications.store');

        Route::post('/submissions/{submission}/grade', [TeacherController::class, 'gradeSubmission'])
            ->name('submissions.grade');

        Route::post('/attendances', [TeacherController::class, 'storeAttendance'])
            ->name('attendances.store');

        Route::delete('/attendances/{attendance}', [TeacherController::class, 'destroyAttendance'])
            ->name('attendances.destroy');
    });

=======
>>>>>>> upstream/main
// Student routes
Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentController::class, 'index'])
            ->name('dashboard');

        Route::post('/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment'])
            ->name('assignments.submit');

        Route::post('/forums/{forum}/publications', [StudentController::class, 'storePublication'])
            ->name('publications.store');
    });
<<<<<<< HEAD
=======
    
>>>>>>> upstream/main

require __DIR__.'/auth.php';