<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TestStudentLogout extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:student-logout';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test student logout functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Student Logout Functionality...');
        
        // Get a student user
        $user = User::where('role', 'Student')->first();
        if (!$user) {
            $this->error('No student user found. Please create a student user first.');
            return 1;
        }
        
        $this->info("Testing with user: {$user->name} ({$user->email})");
        
        // Test logout route exists
        if (\Illuminate\Support\Facades\Route::has('logout')) {
            $this->info('✓ Logout route exists');
        } else {
            $this->error('✗ Logout route is missing');
            return 1;
        }
        
        // Test that the logout form in the menu has the correct structure
        $studentMenuPath = resource_path('views/components/menu/student.blade.php');
        if (file_exists($studentMenuPath)) {
            $menuContent = file_get_contents($studentMenuPath);
            
            // Check for logout form structure
            if (strpos($menuContent, 'route(\'logout\')') !== false) {
                $this->info('✓ Logout form found in student menu');
            } else {
                $this->error('✗ Logout form not found in student menu');
            }
            
            // Check for CSRF token
            if (strpos($menuContent, '@csrf') !== false) {
                $this->info('✓ CSRF token included in logout form');
            } else {
                $this->error('✗ CSRF token missing from logout form');
            }
            
            // Check for Alpine.js click handler
            if (strpos($menuContent, '@click.prevent') !== false) {
                $this->info('✓ Alpine.js click handler present');
            } else {
                $this->error('✗ Alpine.js click handler missing');
            }
        } else {
            $this->error('✗ Student menu file not found');
            return 1;
        }
        
        $this->info('✅ Student logout functionality test completed!');
        return 0;
    }
}