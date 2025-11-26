<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    // 1. GET /courses
    public function index()
    {
        // Fetch all courses with their instructor info
        $courses = Course::with('instructor')->get();
        
        // Return as a collection of resources
        return CourseResource::collection($courses);
    }

    // 2. GET /course/{id}
    public function show($id)
    {
        $course = Course::with(['instructor', 'students'])->find($id);

        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }

        return new CourseResource($course);
    }

    // 3. POST /progress/update
    public function updateProgress(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'percentage' => 'required|integer|min:0|max:100',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $progress = Progress::updateOrCreate(
            [
                'student_id' => $user->Academic_ID, // Using your custom key
                'course_id'  => $request->course_id,
            ],
            [
                'percentage'     => $request->percentage,
                'last_access_at' => now(),
            ]
        );

        return response()->json([
            'message' => 'Progress updated successfully',
            'data' => [
                'course_id' => $progress->course_id,
                'percentage' => $progress->percentage,
            ]
        ]);
    }

    // 4. GET /student/performance
    public function studentPerformance()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Calculate stats
        $enrolledCount = $user->enrolledCourses()->count();
        
        // Calculate average progress across all enrolled courses
        // We join the progress table to get the percentage
        $averageProgress = Progress::where('student_id', $user->Academic_ID)->avg('percentage');

        // Count total submissions made by the student
        $submissionsCount = $user->submissions()->count();

        return response()->json([
            'student' => $user->name,
            'performance' => [
                'courses_enrolled' => $enrolledCount,
                'average_progress' => round($averageProgress ?? 0, 2) . '%',
                'assignments_submitted' => $submissionsCount,
            ]
        ]);
    }
}