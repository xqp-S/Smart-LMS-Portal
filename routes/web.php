<?php

use App\Http\Controllers\ProgressController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ProfileController;
use App\Models\Assignment;
use App\Models\User;
use App\Models\Course;
use App\Models\Progress;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    // 1. Check if user is logged in (Logic relies on Auth::user())
    if (!Auth::check()) {
        return "Please log in first to test this page!";
    }

    // 2. Fetch all courses so we can test the buttons
    $courses = \App\Models\Course::all();

    // 3. Return a specific test view
    return view('test', compact('courses'));
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard2');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



Route::controller(CourseController::class)->group(function () {
    
   // Resources
    Route::resource('courses', CourseController::class);
    Route::resource('users', UserController::class);
    Route::resource('assignments', AssignmentController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::resource('submissions', SubmissionController::class);

    });




    

    // Course materials (file upload tied to a course)
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])
        ->name('courses.materials.store');

    // Student Progress Page
Route::get('/my-progress', [ProgressController::class, 'index'])
    ->name('progress.index');
    Route::post('/courses/{course}/progress', [ProgressController::class, 'update'])
        ->name('courses.progress.update');

    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
});

require __DIR__ . '/auth.php';


















// //testing
// Route::get('/dashboard/admin', function () {
//     return view('dashboard.admin');
// })->name('dashboard.admin');

// Route::get('/dashboard/instructor', function () {
//     return view('dashboard.instructor');
// })->name('dashboard.instructor');

// Route::get('/dashboard/student', function () {
//     return view('dashboard.student');
// })->name('dashboard.student');
