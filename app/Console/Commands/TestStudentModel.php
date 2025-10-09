<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\User;
use App\Models\Department;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class TestStudentModel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:student-model';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test student model with all required fields';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Student Model with All Required Fields...');
        
        // Check if we have a department
        $department = Department::first();
        if (!$department) {
            $this->error('No department found. Please create a department first.');
            return 1;
        }
        
        $this->info("Using department: {$department->name}");
        
        // Check if we have a course
        $course = Course::first();
        if (!$course) {
            $this->warn('No course found. Creating a test course...');
            $course = Course::create([
                'name' => 'Test Course',
                'code' => 'TEST101',
                'department_id' => $department->id,
                'description' => 'Test course for student creation',
                'duration_years' => 4,
                'total_units' => 120
            ]);
            $this->info("Created course: {$course->name}");
        } else {
            $this->info("Using course: {$course->name}");
        }
        
        // Test data with all required fields
        $studentData = [
            'name' => 'Model Test Student',
            'gender' => 'Male',
            'email' => 'modeltest@example.com',
            'dob' => '2001-03-20',
            'age' => 24,
            'student_id' => '20250006',
            'department_id' => $department->id,
            'course_id' => $course->id,
            'year_level' => 1
        ];
        
        try {
            $this->info('Creating student record with all fields...');
            $student = Student::create($studentData);
            
            $this->info('✓ Student created successfully');
            $this->line("Student ID: {$student->id}");
            $this->line("Student Name: {$student->name}");
            $this->line("Student Email: {$student->email}");
            $this->line("Student Student ID: {$student->student_id}");
            $this->line("Department ID: {$student->department_id}");
            $this->line("Course ID: {$student->course_id}");
            $this->line("Year Level: {$student->year_level}");
            
            // Verify all fields were saved correctly
            $savedStudent = Student::find($student->id);
            $allFieldsCorrect = true;
            
            foreach ($studentData as $field => $value) {
                if ($savedStudent->$field !== $value) {
                    $this->error("✗ Field {$field} not saved correctly. Expected: {$value}, Got: {$savedStudent->$field}");
                    $allFieldsCorrect = false;
                }
            }
            
            if ($allFieldsCorrect) {
                $this->info('✓ All fields correctly saved in database');
                
                // Test relationships
                $this->info('Testing relationships...');
                $department = $student->department;
                if ($department) {
                    $this->info("✓ Department relationship working: {$department->name}");
                } else {
                    $this->warn("⚠ Department relationship not working");
                }
                
                $course = $student->course;
                if ($course) {
                    $this->info("✓ Course relationship working: {$course->name}");
                } else {
                    $this->warn("⚠ Course relationship not working");
                }
                
                // Clean up test record
                $student->delete();
                $this->info('✓ Test record cleaned up');
            } else {
                $this->error('✗ Some fields not saved correctly');
            }
            
        } catch (\Exception $e) {
            $this->error('✗ Failed to create student: ' . $e->getMessage());
            return 1;
        }
        
        $this->info('✅ Student model test completed successfully!');
        return 0;
    }
}