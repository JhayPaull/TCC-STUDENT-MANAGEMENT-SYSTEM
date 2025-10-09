<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TestAttendanceMenuIntegration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:attendance-menu';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test attendance menu integration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Attendance Menu Integration...');
        
        // Check student menu for attendance link
        $studentMenu = resource_path('views/components/menu/student.blade.php');
        if (File::exists($studentMenu)) {
            $content = File::get($studentMenu);
            if (strpos($content, 'student.attendance') !== false) {
                $this->info('✓ Student menu includes attendance link');
            } else {
                $this->error('✗ Student menu missing attendance link');
            }
        }
        
        // Check faculty menu for attendance link
        $facultyMenu = resource_path('views/components/menu/faculty.blade.php');
        if (File::exists($facultyMenu)) {
            $content = File::get($facultyMenu);
            if (strpos($content, 'attendance.index') !== false) {
                $this->info('✓ Faculty menu includes attendance link');
            } else {
                $this->error('✗ Faculty menu missing attendance link');
            }
        }
        
        // Check registrar menu for attendance link
        $registrarMenu = resource_path('views/components/menu/registrar.blade.php');
        if (File::exists($registrarMenu)) {
            $content = File::get($registrarMenu);
            if (strpos($content, 'attendance.index') !== false) {
                $this->info('✓ Registrar menu includes attendance link');
            } else {
                $this->error('✗ Registrar menu missing attendance link');
            }
        }
        
        // Check administrator menu for attendance link
        $adminMenu = resource_path('views/components/menu/administrator.blade.php');
        if (File::exists($adminMenu)) {
            $content = File::get($adminMenu);
            if (strpos($content, 'attendance.index') !== false) {
                $this->info('✓ Administrator menu includes attendance link');
            } else {
                $this->error('✗ Administrator menu missing attendance link');
            }
        }
        
        $this->info('✅ Attendance menu integration test completed!');
        return 0;
    }
}