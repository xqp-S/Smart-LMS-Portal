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

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Your Test Page (Updated to fetch data for the view)
Route::get('/test', function () {
    if (!Auth::check()) {
        return "Please log in first to test this page!";
    }
    $courses = \App\Models\Course::all();
    return view('test', compact('courses'));
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard2');
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------------------------------------------------------------------
    // 🛑 COMMENTED OUT ERROR: The wrapper below causes a crash.
    // REASON: Wrapping everything in 'CourseController' forces Laravel to look 
    // for methods like 'index', 'store' for Users, Assignments, etc. inside 
    // CourseController.php (where they don't exist).
    // ---------------------------------------------------------------------
    // Route::controller(CourseController::class)->group(function () {

    // Resources (These must be independent, not wrapped in one controller)
    Route::resource('courses', CourseController::class);
    Route::resource('users', UserController::class);
    Route::resource('assignments', AssignmentController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::resource('submissions', SubmissionController::class);
    Route::get('/submissions/{submission}/download', [SubmissionController::class, 'download'])->name('submissions.download');

    // }); // <--- End of commented out wrapper
    // ---------------------------------------------------------------------

    // --- CUSTOM ACTIONS ---

    // 1. Enroll & Drop
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');

    // NEW: Added this route for the "Drop" button in your view
    Route::delete('/courses/{course}/drop', [EnrollmentController::class, 'destroy'])->name('courses.drop');

    // 2. Materials Upload
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])->name('courses.materials.store');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');

    // 3. Student Progress
    Route::get('/my-progress', [ProgressController::class, 'index'])->name('progress.index');
    Route::post('/courses/{course}/progress', [ProgressController::class, 'update'])->name('courses.progress.update');


    // ==========================================================================
    // SIDEBAR PLACEHOLDERS (Required for Dashboard Layout)
    // REASON: Your new sidebar.blade.php has links like 'student.exams' or 
    // 'admin.reports'. If these routes don't exist here, the page crashes (500 Error).
    // ==========================================================================

    Route::prefix('student')->name('student.')->group(function () {
        Route::get('assignments', fn() => 'Student Assignments Page')->name('assignments.index');
        Route::get('exams', fn() => 'Student Exams Page')->name('exams.index');
        Route::get('grades', [\App\Http\Controllers\GradeController::class, 'index'])->name('grades.index');
        Route::get('calendar', fn() => 'Student Calendar Page')->name('calendar.index');
        Route::get('attendance', fn() => 'Student Attendance Page')->name('attendance.index');
    });

    Route::prefix('instructor')->name('instructor.')->group(function () {
        Route::get('materials', fn() => 'Materials Manager')->name('materials.index');
        Route::get('quizzes', fn() => 'Quiz Manager')->name('quizzes.index');
        Route::get('questions', fn() => 'Question Bank')->name('questions.index');
    });

    Route::prefix('teacher')->name('teacher.')->group(function () {
        Route::get('students', fn() => 'My Students')->name('students.index');
        Route::get('attendance', fn() => 'Attendance')->name('attendance.index');
        // Note: If sidebar links to teacher.assignments, we map it here
        Route::get('assignments', fn() => 'Assignment Manager')->name('assignments.index');
        Route::get('submissions', fn() => 'Submission Inbox')->name('submissions.index');
        Route::get('gradebook', fn() => 'Gradebook')->name('gradebook.index');
        Route::get('announcements', fn() => 'Announcements')->name('announcements.index');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('users', fn() => 'User List')->name('users.index');
        Route::get('users/create', fn() => 'Create User')->name('users.create');
        // Note: Mapping admin.courses to the actual controller
        Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');

        Route::get('terms', fn() => 'Semesters')->name('terms.index');
        Route::get('departments', fn() => 'Departments')->name('departments.index');
        Route::get('logs', fn() => 'Logs')->name('logs.index');
        Route::get('announcements', fn() => 'Global Notices')->name('announcements.index');
        Route::get('reports', fn() => 'Reports')->name('reports.index');
        Route::get('settings', fn() => 'Settings')->name('settings.index');
    });
});

require __DIR__ . '/auth.php';

// ---------------------------------------------------------------------
// COMMENTED OUT OLD TEST ROUTES
// REASON: These are now replaced by the 'prefix' groups above which are 
// safer and cover all the links in your new Sidebar.
// ---------------------------------------------------------------------
// Route::get('/dashboard/admin', function () {
//     return view('dashboard.admin');
// })->name('dashboard.admin');

// Route::get('/dashboard/instructor', function () {
//     return view('dashboard.instructor');
// })->name('dashboard.instructor');

// Route::get('/dashboard/student', function () {
//     return view('dashboard.student');
// })->name('dashboard.student');