<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\GradeController;

// Home
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Assignments (list page)
Route::get('/assignments', [AssignmentController::class, 'index'])
    ->middleware(['auth'])
    ->name('assignments.index');

// Create Assignment (form page)
Route::get('/assignments/create', [AssignmentController::class, 'create'])
    ->middleware(['auth'])
    ->name('assignments.create');

// Store Assignment (submit form)
Route::post('/assignments', [AssignmentController::class, 'store'])
    ->middleware(['auth'])
    ->name('assignments.store');

// Submissions
Route::get('/submissions', [SubmissionController::class, 'index'])
    ->middleware(['auth'])
    ->name('submissions.index');

// Grades
Route::get('/grades', [GradeController::class, 'index'])
    ->middleware(['auth'])
    ->name('grades.index');

// Profile (default Laravel Breeze/Jetstream)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';