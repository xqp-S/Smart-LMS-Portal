<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(Request $request, Assignment $assignment)
    {
     // Add a check: if (!Auth::user()->isStudent()) { abort(403); }

        $request->validate([
            'submission_file' => 'required|file|mimes:pdf,doc,docx,zip|max:5000',
        ]);
        
        // 1. Store the file on the server (e.g., storage/app/submissions)
        $filePath = $request->file('submission_file')->store('submissions');

        // 2. Create the submission record
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => Auth::user()->Academic_ID, // Use the Academic_ID
            'file_path' => $filePath,
        ]);
        
        return back()->with('success', 'Assignment submitted successfully!');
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
    public function update(Request $request, Submission $submission)
    {
       // Add a check: if (!Auth::user()->isInstructor()) { abort(403); }
        
        $validated = $request->validate([
            'grade' => 'required|numeric|min:0|max:'.$submission->assignment->max_score,
            'feedback' => 'nullable|string',
        ]);

        // Security check: Ensure instructor teaches this course
        if ($submission->assignment->course->instructor_id !== Auth::user()->Academic_ID) {
            abort(403, 'Unauthorized to grade this submission.');
        }

        $submission->update($validated);

        return back()->with('success', 'Grade recorded successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
