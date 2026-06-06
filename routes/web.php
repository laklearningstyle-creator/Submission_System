<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');

// });

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth','verified'])
  ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('roles',RoleController::class);
    Route::resource('user',UserController::class);
    // Route::resource('courses', CourseController::class);
    // Add these routes to your existing web.php file, inside the auth middleware group

    // Bulk delete
    Route::delete('/courses/bulk-delete', [CourseController::class, 'bulkDelete'])->name('courses.bulk-delete');

    // Toggle status
    Route::patch('/courses/{id}/toggle-status', [CourseController::class, 'toggleStatus'])->name('courses.toggle-status');

    // Export courses
    Route::get('/courses/export', [CourseController::class, 'export'])->name('courses.export');

    // Statistics API
    Route::get('/courses/statistics', [CourseController::class, 'statistics'])->name('courses.statistics');

    // AJAX search
    Route::get('/courses/search-ajax', [CourseController::class, 'searchAjax'])->name('courses.search-ajax');

    // Duplicate course
    Route::post('/courses/{id}/duplicate', [CourseController::class, 'duplicate'])->name('courses.duplicate');


    Route::get('/profile',
        [ProfileController::class,'edit'])
        ->name('profile.edit');

    Route::patch('/profile',
        [ProfileController::class,'update'])
        ->name('profile.update');

    Route::delete('/profile',
        [ProfileController::class,'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';