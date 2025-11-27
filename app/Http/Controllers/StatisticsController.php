<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index()
    {
        // Security: Only Admins can view reports
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to Admin Reports.');
        }

        // --- CHART 1: User Roles Distribution (Pie Chart) ---
        // Result: ['student' => 50, 'instructor' => 5, 'admin' => 2]
        $rolesData = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role')
            ->toArray();

        // --- CHART 2: Top 5 Popular Courses (Bar Chart) ---
        $popularCourses = Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->take(5)
            ->get();

        // --- CHART 3: Enrollment Growth (Line Chart) ---
        // Get enrollments per month for the last 6 months
        // Note: Using MySQL syntax (DATE_FORMAT). If using SQLite, this query differs.
        $enrollmentGrowth = Enrollment::select(
            DB::raw('count(id) as count'),
            DB::raw("DATE_FORMAT(created_at, '%M') as month_name"),
            DB::raw('MONTH(created_at) as month_num')
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('month_name', 'month_num')
        ->orderBy('month_num')
        ->get();

        // Summary Cards Data
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();

        return view('admin.reports.index', compact(
            'rolesData', 
            'popularCourses', 
            'enrollmentGrowth',
            'totalUsers',
            'totalCourses',
            'totalEnrollments'
        ));
    }
}