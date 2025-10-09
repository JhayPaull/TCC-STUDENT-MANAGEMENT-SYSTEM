<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class VerifyStudentViews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verify:student-views';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify all student menu views exist';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Verifying Student Menu Views...');
        
        // Define expected views for student menu items
        $expectedViews = [
            'My Subjects' => 'modules/student/subjects.blade.php',
            'My Attendance' => 'modules/student/attendance.blade.php',
            'Course History' => 'modules/student/course-history.blade.php',
            'Complaint' => 'modules/student/complaints.blade.php',
            'Community' => 'modules/student/community.blade.php',
        ];
        
        $viewsPath = resource_path('views');
        $missingViews = [];
        $existingViews = [];
        
        foreach ($expectedViews as $menuItem => $viewPath) {
            $fullPath = $viewsPath . '/' . $viewPath;
            if (File::exists($fullPath)) {
                $existingViews[] = $menuItem;
                $this->info("✓ View for '{$menuItem}' exists: {$viewPath}");
            } else {
                $missingViews[] = $menuItem;
                $this->error("✗ View for '{$menuItem}' is missing: {$viewPath}");
            }
        }
        
        // Check dashboard view
        $dashboardView = 'student/new-dashboard.blade.php';
        $dashboardPath = $viewsPath . '/' . $dashboardView;
        if (File::exists($dashboardPath)) {
            $this->info("✓ Dashboard view exists: {$dashboardView}");
        } else {
            $this->error("✗ Dashboard view is missing: {$dashboardView}");
        }
        
        $this->line('');
        $this->info('Summary:');
        $this->line('Existing views: ' . count($existingViews));
        $this->line('Missing views: ' . count($missingViews));
        
        if (count($missingViews) > 0) {
            $this->line('Missing views:');
            foreach ($missingViews as $view) {
                $this->line("  - {$view}");
            }
            return 1;
        }
        
        $this->info('✅ All student menu views are present!');
        return 0;
    }
}