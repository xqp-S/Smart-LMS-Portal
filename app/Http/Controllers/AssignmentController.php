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
        // This tells the IDE/analyzer: "Even though Auth::user() returns a generic User object,
        // please treat the variable $user as an instance of our specific model, \App\Models\User."
        // Once the analyzer knows the class, it correctly finds the isInstructor() method.
        $user = Auth::user();

        $assignments = Assignment::whereIn('course_id', $user->teachingCourses->pluck('id'))->with('course')->get();
        
        return view('assignments.index', compact('assignments'));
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
        // Add a check: if (!Auth::user()->isInstructor()) { abort(403); }

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after:today',
            'max_score' => 'required|integer|min:1',
        ]);
        
        // Security check: Ensure the instructor owns the course
        $course = Course::findOrFail($validated['course_id']);
        if ($course->instructor_id !== Auth::user()->Academic_ID) {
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
    // Fetch the Course, and all Submissions related to this assignment
    $assignment->load(['course', 'submissions']);

    // 2. Authorization Check: Who is allowed to see this assignment?
    
    // Check if the assignment belongs to a course the user is involved with
    $isInstructor = ($assignment->course->instructor_id === $user->Academic_ID);
    $isStudent = $user->enrolledCourses->contains($assignment->course);
    $isAdmin = $user->isAdmin();
    
    if (!$isAdmin && !$isInstructor && !$isStudent) {
        // If the user is none of the above, they should not see this page.
        abort(403, 'Unauthorized. You are not linked to this course.');
    }
    
    // 3. Filter Submissions for Students
    $submissions = $assignment->submissions;
    $userSubmission = null;
    
    if ($user->isStudent()) {
        // A student should only see their own submission (if it exists)
        $userSubmission = $submissions->where('student_id', $user->Academic_ID)->first();
    } 
    
    // 4. Return View
    return view('assignments.show', [
        'assignment' => $assignment,
        'userSubmission' => $userSubmission, // Only used by student
        'submissions' => $submissions,       // Only used by instructor/admin
    ]);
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
