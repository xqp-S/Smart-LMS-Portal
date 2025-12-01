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
        
        // Default response based on role
        if ($user->isAdmin()) {
            $response = "I can help you with **system stats**, **users**, **courses**, or **settings**.";
        } elseif ($user->isInstructor()) {
            $response = "I can help you with your **courses**, **submissions**, **students**, or **schedule**.";
        } else {
            $response = "I can help you with **courses**, **assignments**, **grades**, **attendance**, or **progress**.";
        }

        // --- GREETING ---
        if (str_contains($message, 'hello') || str_contains($message, 'hi') || str_contains($message, 'hey')) {
            $response = "Hello {$user->name}! I am your LMS Assistant. How can I help you today?";
        }

        // =================================================================================
        // ADMIN COMMANDS
        // =================================================================================
        elseif ($user->isAdmin()) {
            // --- ACTION COMMANDS ---
            if (str_contains($message, 'close registration')) {
                \App\Models\Setting::setValue('registration_open', '0');
                $response = "✅ **Student Registration** has been **CLOSED**.";
            }
            elseif (str_contains($message, 'open registration')) {
                \App\Models\Setting::setValue('registration_open', '1');
                $response = "✅ **Student Registration** has been **OPENED**.";
            }
            elseif (str_contains($message, 'close enrollment')) {
                \App\Models\Setting::setValue('enrollment_open', '0');
                $response = "✅ **Course Enrollment** has been **CLOSED**.";
            }
            elseif (str_contains($message, 'open enrollment')) {
                \App\Models\Setting::setValue('enrollment_open', '1');
                $response = "✅ **Course Enrollment** has been **OPENED**.";
            }
            // --- INFO COMMANDS ---
            elseif (str_contains($message, 'user') || str_contains($message, 'student') || str_contains($message, 'instructor')) {
                $studentCount = \App\Models\User::where('role', 'student')->count();
                $instructorCount = \App\Models\User::where('role', 'instructor')->count();
                $response = "There are currently **{$studentCount} students** and **{$instructorCount} instructors** in the system.";
            }
            elseif (str_contains($message, 'course')) {
                $courseCount = \App\Models\Course::count();
                $response = "There are **{$courseCount} active courses** in the system.";
            }
            elseif (str_contains($message, 'setting') || str_contains($message, 'status')) {
                $regOpen = \App\Models\Setting::getValue('registration_open') == '1' ? 'Open' : 'Closed';
                $enrollOpen = \App\Models\Setting::getValue('enrollment_open') == '1' ? 'Open' : 'Closed';
                $semester = \App\Models\Semester::getActive();
                $semName = $semester ? $semester->name : 'None';
                
                $response = "<b>System Status:</b><br>" .
                            "- Registration: **{$regOpen}**<br>" .
                            "- Enrollment: **{$enrollOpen}**<br>" .
                            "- Semester: **{$semName}**";
            }
        }

        // =================================================================================
        // INSTRUCTOR COMMANDS
        // =================================================================================
        elseif ($user->isInstructor()) {
            if (str_contains($message, 'course')) {
                $courses = $user->teachingCourses()->pluck('title')->toArray();
                if (count($courses) > 0) {
                    $response = "You are teaching: **" . implode(', ', $courses) . "**.";
                } else {
                    $response = "You are not assigned to any courses yet.";
                }
            }
            elseif (str_contains($message, 'submission') || str_contains($message, 'grade')) {
                // Count ungraded submissions for this instructor's courses
                $courseIds = $user->teachingCourses()->pluck('id');
                $ungradedCount = \App\Models\Submission::whereIn('course_id', $courseIds)
                    ->whereNull('grade')
                    ->count();
                
                if ($ungradedCount > 0) {
                    $response = "You have **{$ungradedCount} pending submissions** to grade.";
                } else {
                    $response = "You have no pending submissions. Great job!";
                }
            }
            elseif (str_contains($message, 'student')) {
                // Count unique students
                $count = \Illuminate\Support\Facades\DB::table('enrollments')
                    ->whereIn('course_id', $user->teachingCourses()->pluck('id'))
                    ->distinct('student_id')
                    ->count('student_id');
                $response = "You have a total of **{$count} unique students** across all your courses.";
            }
        }

        // =================================================================================
        // STUDENT COMMANDS
        // =================================================================================
        elseif ($user->isStudent()) {
            if (str_contains($message, 'course') || str_contains($message, 'class')) {
                $courses = $user->enrolledCourses()->pluck('title')->toArray();
                if (count($courses) > 0) {
                    $response = "You are enrolled in: **" . implode(', ', $courses) . "**.";
                } else {
                    $response = "You are not enrolled in any courses yet.";
                }
            }
            elseif (str_contains($message, 'assignment') || str_contains($message, 'homework') || str_contains($message, 'due')) {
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
            }
            elseif (str_contains($message, 'grade') || str_contains($message, 'score')) {
                $submissions = Submission::where('student_id', $user->Academic_ID)
                    ->whereNotNull('grade')
                    ->with('assignment')
                    ->latest()
                    ->take(3)
                    ->get();

                if ($submissions->count() > 0) {
                    $response = "Your recent grades:<br>";
                    foreach ($submissions as $s) {
                        $response .= "- **{$s->assignment->title}**: {$s->grade}/{$s->assignment->max_score}<br>";
                    }
                } else {
                    $response = "You don't have any graded submissions yet.";
                }
            }
            elseif (str_contains($message, 'attendance')) {
                // Simple attendance summary
                $attendance = \App\Models\Attendance::where('student_id', $user->Academic_ID)->get();
                $present = $attendance->where('status', 'present')->count();
                $absent = $attendance->where('status', 'absent')->count();
                $response = "Attendance Record:<br>- Present: **{$present}**<br>- Absent: **{$absent}**";
            }
            elseif (str_contains($message, 'progress')) {
                $response = "You can track your detailed progress on the <a href='" . route('progress.index') . "' class='text-primary'>My Progress</a> page.";
            }
        }

        return response()->json(['reply' => $response]);
    }
}