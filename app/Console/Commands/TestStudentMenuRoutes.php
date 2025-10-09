<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route as RouteFacade;

class TestStudentMenuRoutes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:student-menu-routes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test all student menu routes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Student Menu Routes...');
        
        // List of expected student routes
        $expectedRoutes = [
            'dashboard', // Main dashboard
            'student.subjects',
            'student.attendance',
            'student.course-history',
            'student.complaints',
            'student.community',
            'profile.show', // Profile settings
        ];
        
        $missingRoutes = [];
        $workingRoutes = [];
        
        foreach ($expectedRoutes as $routeName) {
            if (RouteFacade::has($routeName)) {
                $workingRoutes[] = $routeName;
                $this->info("✓ Route '{$routeName}' exists");
            } else {
                $missingRoutes[] = $routeName;
                $this->error("✗ Route '{$routeName}' is missing");
            }
        }
        
        $this->line('');
        $this->info('Summary:');
        $this->line('Working routes: ' . count($workingRoutes));
        $this->line('Missing routes: ' . count($missingRoutes));
        
        if (count($missingRoutes) > 0) {
            $this->line('Missing routes:');
            foreach ($missingRoutes as $route) {
                $this->line("  - {$route}");
            }
            return 1;
        }
        
        $this->info('✅ All student menu routes are properly configured!');
        return 0;
    }
}