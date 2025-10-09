<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;

class TestAttendanceSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:attendance-system';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the attendance system functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Attendance System...');
        
        // Check if we have students and subjects
        $studentCount = Student::count();
        $subjectCount = Subject::count();
        
        $this->info("Found {$studentCount} students and {$subjectCount} subjects");
        
        if ($studentCount == 0 || $subjectCount == 0) {
            $this->error('Cannot test attendance system - no students or subjects found');
            return 1;
        }
        
        // Get a student and subject for testing
        $student = Student::first();
        $subject = Subject::first();
        
        $this->info("Testing with student: {$student->name} (ID: {$student->student_id})");
        $this->info("Testing with subject: {$subject->subject_title} (Code: {$subject->subject_code})");
        
        // Create a test attendance record
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'date' => now(),
            'status' => 'present',
            'remarks' => 'Test attendance record'
        ]);
        
        $this->info("Created attendance record with ID: {$attendance->id}");
        
        // Verify the record was created
        $foundAttendance = Attendance::find($attendance->id);
        
        if ($foundAttendance) {
            $this->info('Attendance record successfully created and retrieved');
            $this->info("Student: {$foundAttendance->student->name}");
            $this->info("Subject: {$foundAttendance->subject->subject_title}");
            $this->info("Status: {$foundAttendance->status}");
            
            // Test relationships
            $this->info('Testing relationships...');
            
            // Test student relationship
            $studentAttendances = $student->attendances;
            $this->info("Student has {$studentAttendances->count()} attendance records");
            
            // Test subject relationship
            $subjectAttendances = $subject->attendances;
            $this->info("Subject has {$subjectAttendances->count()} attendance records");
            
            // Clean up test record
            $attendance->delete();
            $this->info('Test attendance record cleaned up');
            
            $this->info('✅ Attendance system test completed successfully!');
            return 0;
        } else {
            $this->error('Failed to retrieve attendance record');
            return 1;
        }
    }
}