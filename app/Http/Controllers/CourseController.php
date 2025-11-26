<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller 
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            $courses = Course::with('instructor')->get();
        } elseif ($user->isInstructor()) {
            $courses = $user->teachingCourses()->with('instructor')->get();
        } else {
            $courses = $user->enrolledCourses()->with('instructor')->get();
        }

        return view("courses.index", compact('courses'));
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

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load(['assignments', 'instructor', 'materials']);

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
        ];

        if ($user->isAdmin()) {
            $rules['instructor_id'] = 'required|exists:users,Academic_ID';
        }

        $validated = $request->validate($rules);

        if ($user->isInstructor()) {
            $validated['instructor_id'] = $user->Academic_ID;
        }

        $course->update($validated);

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

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
