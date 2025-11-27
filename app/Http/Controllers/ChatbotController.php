<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:255',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $message = strtolower($request->message);
        
        // Default response
        $response = "I'm sorry, I didn't understand that. You can ask me about your **courses**, **assignments**, **grades**, or **progress**.";

        // --- 1. GREETING ---
        if (str_contains($message, 'hello') || str_contains($message, 'hi') || str_contains($message, 'hey')) {
            $response = "Hello {$user->name}! I am your LMS Assistant. How can I help you today?";
        }

        // --- 2. COURSES LOGIC ---
        elseif (str_contains($message, 'course') || str_contains($message, 'class')) {
            if ($user->isStudent()) {
                $courses = $user->enrolledCourses()->pluck('title')->toArray();
                if (count($courses) > 0) {
                    $list = implode(', ', $courses);
                    $response = "You are currently enrolled in: **{$list}**.";
                } else {
                    $response = "You are not enrolled in any courses yet.";
                }
            } elseif ($user->isInstructor()) {
                $courses = $user->teachingCourses()->pluck('title')->toArray();
                $response = "You are teaching: **" . implode(', ', $courses) . "**.";
            }
        }

        // --- 3. ASSIGNMENTS LOGIC ---
        elseif (str_contains($message, 'assignment') || str_contains($message, 'homework') || str_contains($message, 'due')) {
            if ($user->isStudent()) {
                // Find upcoming assignments
                $assignments = Assignment::whereIn('course_id', $user->enrolledCourses->pluck('id'))
                    ->where('due_date', '>=', now())
                    ->orderBy('due_date')
                    ->take(3)
                    ->get();

                if ($assignments->count() > 0) {
                    $response = "Here are your upcoming assignments:<br>";
                    foreach ($assignments as $a) {
                        $date = \Carbon\Carbon::parse($a->due_date)->format('M d');
                        $response .= "- **{$a->title}** (Due: {$date})<br>";
                    }
                } else {
                    $response = "You have no upcoming assignments due.";
                }
            } else {
                $response = "Instructors can manage assignments from the Dashboard.";
            }
        }

        // --- 4. GRADES LOGIC ---
        elseif (str_contains($message, 'grade') || str_contains($message, 'score') || str_contains($message, 'result')) {
            if ($user->isStudent()) {
                $submissions = Submission::where('student_id', $user->Academic_ID)
                    ->whereNotNull('grade')
                    ->with('assignment')
                    ->latest()
                    ->take(3)
                    ->get();

                if ($submissions->count() > 0) {
                    $response = "Here are your recent grades:<br>";
                    foreach ($submissions as $s) {
                        $response .= "- **{$s->assignment->title}**: {$s->grade}/{$s->assignment->max_score}<br>";
                    }
                } else {
                    $response = "You don't have any graded submissions yet.";
                }
            } else {
                $response = "You can view student grades in the Submission review page.";
            }
        }

        // --- 5. PROGRESS LOGIC ---
        elseif (str_contains($message, 'progress')) {
            $response = "You can track your detailed progress on the <a href='/my-progress' style='color:#fff; text-decoration:underline;'>My Progress</a> page.";
        }

        return response()->json(['reply' => $response]);
    }
}