<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'percentage' => 'required|integer|min:0|max:100',
        ]);

        $progress = Progress::updateOrCreate(
            [
                'student_id' => Auth::id(),
                'course_id'  => $course->id,
            ],
            [
                'percentage'    => $data['percentage'],
                'last_access_at'=> now(),
            ]
        );

        // For now return JSON; UI can be added later
        return response()->json([
            'status'    => 'ok',
            'progress'  => $progress->percentage,
        ]);
    }
}