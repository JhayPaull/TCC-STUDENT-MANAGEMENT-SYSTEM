<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Student;

class FixStudentRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-student-records';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix missing student records for users with Student role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fixing student records...');
        
        // Get all users with Student role
        $studentUsers = User::where('role', 'Student')->get();
        
        $this->info('Found ' . $studentUsers->count() . ' student users');
        
        foreach ($studentUsers as $user) {
            // Check if student record exists
            $student = Student::where('student_id', $user->generated_id)->first();
            
            if (!$student) {
                $this->warn('Missing student record for user: ' . $user->name . ' (ID: ' . $user->id . ', Generated ID: ' . $user->generated_id . ')');
                
                // Create student record
                $student = new Student();
                $student->name = $user->name;
                $student->email = $user->email;
                $student->student_id = $user->generated_id;
                $student->gender = 'Male'; // Default value
                $student->dob = '2000-01-01'; // Default value
                $student->age = 20; // Default value
                $student->department_id = 1; // Default department
                $student->year_level = 1; // Default year level
                $student->save();
                
                $this->info('Created student record for user: ' . $user->name);
            } else {
                $this->info('Student record exists for user: ' . $user->name);
            }
        }
        
        $this->info('Student records fix completed!');
    }
}
