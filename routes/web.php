<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssignmentsController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\GradeReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('courses', CoursesController::class)->only(['index', 'show']);
    Route::post('courses', [CoursesController::class, 'store'])
        ->middleware('permission:upload_content')
        ->name('courses.store');
    Route::post('courses/{course}/enroll', [CoursesController::class, 'enroll'])
        ->middleware('permission:enroll_course')
        ->name('courses.enroll');

    Route::post('courses/{course}/assignments', [AssignmentsController::class, 'store'])
        ->middleware('permission:upload_content')
        ->name('assignments.store');

    Route::get('submissions', [SubmissionsController::class, 'index'])->name('submissions.index');
    Route::post('assignments/{assignment}/submissions', [SubmissionsController::class, 'store'])
        ->middleware('permission:submit_assignment')
        ->name('submissions.store');

    Route::get('instructor/submissions', [SubmissionsController::class, 'instructorIndex'])
        ->name('instructor.submissions');

    Route::get('grade-reviews', [GradeReviewController::class, 'index'])->name('grade-reviews.index');
    Route::post('submissions/{submission}/grade-review', [GradeReviewController::class, 'store'])
        ->name('grade-reviews.store');
    Route::patch('grade-reviews/{gradeReviewRequest}', [GradeReviewController::class, 'update'])
        ->name('grade-reviews.update');

    Route::middleware('admin')->group(function () {
        Route::get('admin/assign-role', [AdminController::class, 'index'])->name('admin.assign-role');
        Route::post('admin/assign-role', [AdminController::class, 'assignRole'])->name('admin.assign-role.store');
    });
});

require __DIR__.'/auth.php';
