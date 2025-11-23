<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create an Admin
        User::create([
            'Academic_ID' => 11111, // Easy to remember ID
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => Hash::make('password'), // Password is 'password'
        ]);

        // 2. Create an Instructor
        User::create([
            'Academic_ID' => 22222,
            'name' => 'Dr. John Smith',
            'email' => 'instructor@test.com',
            'role' => 'instructor',
            'password' => Hash::make('password'),
        ]);

        // 3. Create a Student
        User::create([
            'Academic_ID' => 33333,
            'name' => 'Jane Student',
            'email' => 'student@test.com',
            'role' => 'student',
            'password' => Hash::make('password'),
        ]);
    }
}