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
use App\Http\Controllers\DashboardController; // Add this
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
    Route::resource('courses', CourseController::class);
    // Add these routes to your existing web.php file, inside the auth middleware group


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