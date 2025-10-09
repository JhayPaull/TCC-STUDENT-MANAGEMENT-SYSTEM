<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Course;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AttendanceTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a department if none exists
        $department = Department::firstOrCreate([
            'name' => 'Computer Science'
        ]);
        
        // Create a course if none exists
        if (!Course::where('code', 'CS101')->exists()) {
            $course = Course::create([
                'department_id' => $department->id,
                'code' => 'CS101',
                'name' => 'Computer Science Fundamentals',
                'description' => 'Fundamental concepts of computer science',
                'duration_years' => 4,
                'total_units' => 120
            ]);
        } else {
            $course = Course::where('code', 'CS101')->first();
        }
        
        // Create a subject if none exists
        if (!Subject::where('subject_code', 'CS101')->exists()) {
            $subject = Subject::create([
                'subject_code' => 'CS101',
                'subject_title' => 'Introduction to Programming',
                'subject_description' => 'Basic programming concepts',
                'subject_lab_unit' => '1',
                'subject_lec_unit' => '2',
                'subject_total_unit' => '3',
                'department_id' => $department->id,
                'course_id' => $course->id
            ]);
        } else {
            $subject = Subject::where('subject_code', 'CS101')->first();
        }
        
        // Create a student user if none exists
        if (!User::where('email', 'student@test.com')->exists()) {
            $studentUser = User::create([
                'email' => 'student@test.com',
                'name' => 'Test Student',
                'password' => Hash::make('password123'),
                'role' => 'Student',
                'status' => 'active',
                'generated_id' => '20250003'
            ]);
        } else {
            $studentUser = User::where('email', 'student@test.com')->first();
        }
        
        // Create a student record if none exists
        if (!Student::where('student_id', '20250003')->exists()) {
            $student = Student::create([
                'student_id' => '20250003',
                'name' => 'Test Student',
                'gender' => 'Male',
                'email' => 'student@test.com',
                'dob' => '2000-01-01',
                'age' => 25,
                'department_id' => $department->id,
                'course_id' => $course->id,
                'year_level' => 1
            ]);
        } else {
            $student = Student::where('student_id', '20250003')->first();
        }
        
        $this->command->info('Test data created successfully!');
        $this->command->info("Department: {$department->name}");
        $this->command->info("Course: {$course->name}");
        $this->command->info("Subject: {$subject->subject_title}");
        $this->command->info("Student: {$student->name} (ID: {$student->student_id})");
    }
}