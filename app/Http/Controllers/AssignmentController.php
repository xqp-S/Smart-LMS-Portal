<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $assignments = collect(); // Start with an empty collection

        // 1. LOGIC FOR STUDENTS
        if ($user->isStudent()) {
            // Get assignments only for courses the student is ENROLLED in
            $assignments = Assignment::whereIn('course_id', $user->enrolledCourses->pluck('id'))
                ->with('course')
                ->orderBy('due_date', 'asc') // Sort by upcoming dates
                ->get();
        }
        // 2. LOGIC FOR INSTRUCTORS
        elseif ($user->isInstructor()) {
            // Get assignments only for courses the instructor TEACHES
            $assignments = Assignment::whereIn('course_id', $user->teachingCourses->pluck('id'))
                ->with('course')
                ->orderBy('due_date', 'asc')
                ->get();
        }
        // 3. LOGIC FOR ADMIN
        elseif ($user->isAdmin()) {
            // Admin sees everything
            $assignments = Assignment::with('course')->get();
        }

        return view('assignments.index', compact('assignments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Security: Only Instructors can create assignments
        if (!$user->isInstructor()) {
            abort(403, 'Only instructors can create assignments.');
        }

        // Fetch courses taught by this instructor to populate the dropdown
        $courses = $user->teachingCourses;

        return view('assignments.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->isInstructor()) {
            abort(403);
        }

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after:today',
            'max_score' => 'required|integer|min:1',
        ]);

        // Security check: Ensure the instructor owns the course
        $course = Course::findOrFail($validated['course_id']);

        if ($course->instructor_id !== $user->Academic_ID) {
            abort(403, 'You do not teach this course.');
        }

        Assignment::create($validated);

        return redirect()->route('assignments.index')->with('success', 'Assignment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Eager Load Dependencies
        $assignment->load(['course', 'submissions']);

        // 2. Authorization Check
        $isInstructor = ($assignment->course->instructor_id === $user->Academic_ID);
        $isStudent = $user->enrolledCourses->contains($assignment->course);
        $isAdmin = $user->isAdmin();

        if (!$isAdmin && !$isInstructor && !$isStudent) {
            abort(403, 'Unauthorized. You are not linked to this course.');
        }

        // 3. Filter Submissions for Students
        $submissions = $assignment->submissions;
        $userSubmission = null;

        if ($user->isStudent()) {
            $userSubmission = $submissions->where('student_id', $user->Academic_ID)->first();
        }

        // 4. Return View
        return view('assignments.show', [
            'assignment' => $assignment,
            'userSubmission' => $userSubmission,
            'submissions' => $submissions,
        ]);
    }

    public function edit(string $id)
    {
        // Placeholder
    }

    public function update(Request $request, string $id)
    {
        // Placeholder
    }

    public function destroy(string $id)
    {
        // Placeholder
    }
}
