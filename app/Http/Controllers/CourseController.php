<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Traits\LogsActivity;

class CourseController extends Controller
{
    use LogsActivity;

    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index(Request $request, $departmentCode = null)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $baseQuery = Course::with(['instructor', 'department']);

        // 1. FILTERING LOGIC
        if ($departmentCode) {
            $baseQuery->whereHas('department', function ($query) use ($departmentCode) {
                $query->where('code', $departmentCode);
            });
        }

        // 2. ROLE-BASED LOGIC
        if ($user->isAdmin()) {
            $courses = $baseQuery->get();
        } elseif ($user->isInstructor()) {
            // Note: This requires complex merging or a different view. For simplicity,
            // we will let the instructor see ALL their courses OR the filtered view.
            $courses = $baseQuery->where('instructor_id', $user->Academic_ID)->get();
        } else {
            // Student sees all available courses
            $courses = $baseQuery->get();
        }

        return view('courses.index', compact('courses'));
    }

    public function available()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Get IDs of courses the user is already in
        $enrolledIds = $user->enrolledCourses->pluck('id');

        // Fetch courses appearing in the 'courses' table BUT NOT in 'enrolledIds'
        $courses = Course::whereNotIn('id', $enrolledIds)->get();

        return view('courses.available', compact('courses'));
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ! $user->isInstructor()) {
            abort(403);
        }

        $instructors = User::where('role', 'instructor')->get();



        return view('courses.create', compact('instructors'));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ! $user->isInstructor()) {
            abort(403);
        }

        $rules = [
            'title'       => 'required|string|max:255',
            'course_code' => 'required|string|unique:courses,course_code',
            'classroom'   => 'required|string|max:50',
            'course_type' => 'required|in:theory,lab',
        ];

        if ($user->isAdmin()) {
            $rules['instructor_id'] = 'required|exists:users,Academic_ID';
        }

        $validated = $request->validate($rules);

        if ($user->isInstructor()) {
            $validated['instructor_id'] = $user->Academic_ID;
        }

        $newCourse = Course::create($validated);

        $this->recordLog('created', $newCourse);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load(['assignments', 'instructor', 'materials', 'department']);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ! ($user->isInstructor() && $course->instructor_id === $user->Academic_ID)) {
            abort(403);
        }

        $instructors = User::where('role', 'instructor')->get();

        return view('courses.edit', compact('course', 'instructors'));
    }

    public function update(Request $request, Course $course)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ! ($user->isInstructor() && $course->instructor_id === $user->Academic_ID)) {
            abort(403);
        }

        $rules = [
            'title'       => 'required|string|max:255',
            'course_code' => 'required|string|unique:courses,course_code,' . $course->id,
            'classroom'   => 'required|string|max:50',
            'course_type' => 'required|in:theory,lab',
        ];

        if ($user->isAdmin()) {
            $rules['instructor_id'] = 'required|exists:users,Academic_ID';
        }

        $validated = $request->validate($rules);

        if ($user->isInstructor()) {
            $validated['instructor_id'] = $user->Academic_ID;
        }

        $course->update($validated);

        $this->recordLog('updated', $course);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ! ($user->isInstructor() && $course->instructor_id === $user->Academic_ID)) {
            abort(403);
        }

        $this->recordLog('deleted', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
