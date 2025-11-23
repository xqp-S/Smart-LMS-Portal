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
    public function show(string $id)
    {
        //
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
