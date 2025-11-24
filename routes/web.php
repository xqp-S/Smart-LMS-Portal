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
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard2');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resources
    Route::resource('courses', CourseController::class);
    Route::resource('users', UserController::class);
    Route::resource('assignments', AssignmentController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::resource('submissions', SubmissionController::class);

    // Course materials (file upload tied to a course)
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])
        ->name('courses.materials.store');

    // Student progress update
    Route::post('/courses/{course}/progress', [ProgressController::class, 'update'])
        ->name('courses.progress.update');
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
