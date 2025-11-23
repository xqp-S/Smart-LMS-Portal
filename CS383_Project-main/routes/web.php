<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\SubmissionController;



use App\Http\Controllers\ProfileController;
use App\Models\Assignment;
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
});


Route::resource('courses', CourseController::class);
Route::resource('users', UserController::class);
Route::resource('assignments', AssignmentController::class);
Route::resource('meterials', MaterialController::class);
Route::resource('enrollments', EnrollmentController::class);
Route::resource('submissions', SubmissionController::class);


require __DIR__.'/auth.php';
