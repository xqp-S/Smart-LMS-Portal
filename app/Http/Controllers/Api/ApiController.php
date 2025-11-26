<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Resources\ProgressResource;
use App\Http\Resources\StudentPerformanceResource;
use App\Models\Course;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    // 1. GET /courses
    public function index()
    {
        $courses = Course::with('instructor')->get();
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
                'student_id' => $user->Academic_ID, 
                'course_id'  => $request->course_id,
            ],
            [
                'percentage'     => $request->percentage,
                'last_access_at' => now(),
            ]
        );

        // USE THE RESOURCE HERE
        return new ProgressResource($progress);
    }

    // 4. GET /student/performance
    public function studentPerformance()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $stats = [
            'student' => $user,
            'enrolled_count' => $user->enrolledCourses()->count(),
            'submissions_count' => $user->submissions()->count(),
            'average_progress' => round(
                Progress::where('student_id', $user->Academic_ID)->avg('percentage') ?? 0, 
                2
            ),
        ];

        // USE THE RESOURCE HERE
        return new StudentPerformanceResource($stats);
    }
}