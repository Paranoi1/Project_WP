<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\CourseUserController;
use App\Http\Controllers\Student\CalendarController;
use App\Http\Controllers\Admin\EnquiryController;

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

        Route::get('/users', [ClassController::class, 'usersIndex'])
            ->name('users.index');

        Route::post('/users', [ClassController::class, 'storeUser'])
            ->name('users.store');

        Route::get('/enquiries', [EnquiryController::class, 'index'])
        ->name('enquiries.index');

        Route::post('/enrollments', [ClassController::class, 'storeEnrollment'])
            ->name('enrollments.store');

        Route::get('/classes/{courseId}/modules', [ModuleController::class, 'index'])
            ->name('classes.modules.index');

        Route::post('/classes/{courseId}/modules', [ModuleController::class, 'store'])
            ->name('classes.modules.store');

        Route::put('/classes/{courseId}/modules/{moduleId}', [ModuleController::class, 'update'])
            ->name('classes.modules.update');

        Route::delete('/classes/{courseId}/modules/{moduleId}', [ModuleController::class, 'destroy'])
            ->name('classes.modules.destroy');

        Route::get('/classes/{courseId}/modules/manage', [ModuleController::class, 'manage'])
            ->name('classes.modules.manage');

        Route::get('/classes/{courseId}/users', [CourseUserController::class, 'index'])
            ->name('classes.users.index');

        Route::post('/classes/{courseId}/users', [CourseUserController::class, 'store'])
            ->name('classes.users.store');

        Route::delete('/classes/{courseId}/users/{userId}', [CourseUserController::class, 'destroy'])
            ->name('classes.users.destroy');
    });

// Teacher routes
Route::middleware(['auth', 'teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'index'])
            ->name('dashboard');

        Route::get('/forums', [TeacherController::class, 'forums'])
            ->name('forums.index');

        Route::get('/courses/{course}', [TeacherController::class, 'showCourse'])
            ->name('courses.show');

        Route::get('/courses/{course}/subjects/{module}', [TeacherController::class, 'showSubject'])
            ->name('subjects.show');

        Route::get('/courses/{course}/subjects/{module}/assignments', [TeacherController::class, 'subjectAssignments'])
            ->name('subjects.assignments');

        Route::get('/assignments/{assignment}', [TeacherController::class, 'showAssignment'])
            ->name('assignments.show');

        Route::get('/assignments/{assignment}/file', [TeacherController::class, 'downloadAssignmentFile'])
            ->name('assignments.file');

        Route::get('/assignments/{assignment}/students/{student}', [TeacherController::class, 'showStudentSubmission'])
            ->name('assignments.student');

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

        Route::get('/submissions/{submission}/file', [TeacherController::class, 'downloadSubmissionFile'])
            ->name('submissions.file');

        Route::get('/lectures/{lecture}/file', [TeacherController::class, 'downloadLectureFile'])
            ->name('lectures.file');
    });

// Student routes
Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentController::class, 'index'])
            ->name('dashboard');

        Route::get('/courses/{course}', [StudentController::class, 'showCourse'])
            ->name('courses.show');

        Route::get('/assignments', [StudentController::class, 'assignments'])
            ->name('assignments.index');

        Route::get('/assignments/{assignment}', [StudentController::class, 'showAssignment'])
            ->name('assignments.show');

        Route::get('/schedule', [StudentController::class, 'schedule'])
            ->name('schedule');

        Route::get('/calendar', [CalendarController::class, 'index'])
            ->name('calendar');

        Route::get('/assignments/{assignment}/file', [StudentController::class, 'downloadAssignmentFile'])
            ->name('assignments.file');

        Route::post('/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment'])
            ->name('assignments.submit');

        Route::post('/forums/{forum}/publications', [StudentController::class, 'storePublication'])
            ->name('publications.store');

        Route::get('/submissions/{submission}/file', [StudentController::class, 'downloadSubmissionFile'])
            ->name('submissions.file');

        Route::get('/lectures/{lecture}/file', [StudentController::class, 'downloadLectureFile'])
            ->name('lectures.file');
    });

require __DIR__.'/auth.php';