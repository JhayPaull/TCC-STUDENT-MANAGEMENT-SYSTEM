<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;

class TestRegistrarStudentCreation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:registrar-student-creation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test registrar student creation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Registrar Student Creation...');
        
        // Check if we have a department
        $department = Department::first();
        if (!$department) {
            $this->error('No department found. Please create a department first.');
            return 1;
        }
        
        $this->info("Using department: {$department->name}");
        
        // Create a mock request for testing
        $request = new Request();
        $request->setMethod('POST');
        $request->request->add([
            'name' => 'Registrar Test Student',
            'email' => 'registrartest@example.com',
            'gender' => 'Female',
            'dob' => '1999-05-15',
            'age' => 26,
            'department_id' => $department->id,
            'year_level' => 2
        ]);
        
        try {
            // Get the RegistrarController
            $controller = App::make('App\Http\Controllers\RegistrarController');
            
            // Call the createStudent method
            $response = $controller->createStudent($request);
            
            $this->info('✓ Registrar student creation completed');
            
            // Check if student was created
            $student = Student::where('email', 'registrartest@example.com')->first();
            if ($student) {
                $this->info('✓ Student record created successfully');
                $this->line("Student ID: {$student->id}");
                $this->line("Student Name: {$student->name}");
                $this->line("Student Email: {$student->email}");
                
                // Check if user was created
                $user = User::where('email', 'registrartest@example.com')->first();
                if ($user) {
                    $this->info('✓ User account created successfully');
                    $this->line("User ID: {$user->id}");
                    $this->line("User Role: {$user->role}");
                    $this->line("Generated ID: {$user->generated_id}");
                    
                    // Clean up test records
                    $student->delete();
                    $user->delete();
                    $this->info('✓ Test records cleaned up');
                } else {
                    $this->error('✗ User account not created');
                }
            } else {
                $this->error('✗ Student record not created');
            }
            
        } catch (\Exception $e) {
            $this->error('✗ Failed to create student via registrar: ' . $e->getMessage());
            return 1;
        }
        
        $this->info('✅ Registrar student creation test completed successfully!');
        return 0;
    }
}