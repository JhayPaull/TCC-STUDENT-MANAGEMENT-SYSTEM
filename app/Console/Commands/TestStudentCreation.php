<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class TestStudentCreation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:student-creation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test student creation with email field';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Student Creation with Email Field...');
        
        // Check if we have a department
        $department = Department::first();
        if (!$department) {
            $this->error('No department found. Please create a department first.');
            return 1;
        }
        
        $this->info("Using department: {$department->name}");
        
        // Create a test student
        $studentData = [
            'name' => 'Test Student',
            'gender' => 'Male',
            'email' => 'teststudent@example.com',
            'dob' => '2000-01-01',
            'age' => 25,
            'student_id' => '20250005',
            'department_id' => $department->id,
            'year_level' => 1
        ];
        
        try {
            $student = Student::create($studentData);
            $this->info('✓ Student created successfully');
            $this->line("Student ID: {$student->id}");
            $this->line("Student Name: {$student->name}");
            $this->line("Student Email: {$student->email}");
            
            // Verify the student was saved correctly
            $savedStudent = Student::find($student->id);
            if ($savedStudent && $savedStudent->email === $studentData['email']) {
                $this->info('✓ Email field correctly saved in database');
                
                // Clean up test record
                $student->delete();
                $this->info('✓ Test record cleaned up');
            } else {
                $this->error('✗ Email field not saved correctly');
            }
            
        } catch (\Exception $e) {
            $this->error('✗ Failed to create student: ' . $e->getMessage());
            return 1;
        }
        
        $this->info('✅ Student creation test completed successfully!');
        return 0;
    }
}