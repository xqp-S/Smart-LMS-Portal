<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TestDataSedeer extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'Academic_ID' => '1000', // IMPORTANT: Use your custom key
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $instructor = User::create([
            'Academic_ID' => '2000',
            'name' => 'Professor Smith',
            'email' => 'instructor@test.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
        ]);

        $student = User::create([
            'Academic_ID' => '3000',
            'name' => 'Student Alex',
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // 2. Create Departments (NEW)
        $deptCS = Department::create([
            'name' => 'Computer Science',
            'code' => 'CS',
            
        ]);

        $deptIT = Department::create([
            'name' => 'Information Technology',
            'code' => 'IT',
            
        ]);

        // 3. Create Courses (Update to include department_id)
        $course1 = Course::create([
            'title' => 'Advanced Laravel',
            'course_code' => 'CS501',
            'instructor_id' => $instructor->Academic_ID,
            'classroom' => 'Room 304',
            'course_type' => 'theory',
            'department_id' => $deptCS->id, // <--- Linked!
        ]);

        $course2 = Course::create([
            'title' => 'Web Security',
            'course_code' => 'CS502',
            'instructor_id' => $instructor->Academic_ID,
            'classroom' => 'Lab A',
            'course_type' => 'lab',
            'department_id' => $deptIT->id, // <--- Linked!
        ]);
        // 3. Enroll the Student in Course 1 (using the pivot table)
        Enrollment::create([
            'student_id' => $student->Academic_ID,
            'course_id' => $course1->id,
        ]);
    }
}
