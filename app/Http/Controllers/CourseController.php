<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        // This tells the IDE/analyzer: "Even though Auth::user() returns a generic User object,
        // please treat the variable $user as an instance of our specific model, \App\Models\User."
        // Once the analyzer knows the class, it correctly finds the isInstructor() method.
        $user = Auth::user();

        // Check roles using the helper functions we added to the User Model
        if ($user->isAdmin()) {
            // Admin sees all courses
            $courses = Course::all();
        } elseif ($user->isInstructor()) {
            // Instructor sees only their courses (uses the teachingCourses relationship)
            $courses = $user->teachingCourses;

            // OR: If you need to eager load the instructor to avoid N+1 problem:
            // $courses = $user->teachingCourses()->with('instructor')->get();

        } else { // Must be a Student
            // Student sees only courses they are enrolled in (uses the enrolledCourses relationship)
            $courses = $user->enrolledCourses;
        }
        
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Add a check: if (!Auth::user()->isAdmin()) { abort(403); }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_code' => 'required|string|unique:courses',
            // Ensure the instructor_id belongs to an actual Instructor user
            'instructor_id' => 'required|exists:users,Academic_ID',
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        // Eager load assignments and the instructor for the view
        $course->load(['assignments', 'instructor']);

        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
