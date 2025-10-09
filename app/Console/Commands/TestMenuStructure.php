<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TestMenuStructure extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:menu-structure';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the menu structure components';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Menu Structure...');
        
        // Check if menu directory exists
        if (!File::exists(resource_path('views/components/menu'))) {
            $this->error('Menu directory not found!');
            return 1;
        }
        
        // List all menu files
        $menuFiles = File::files(resource_path('views/components/menu'));
        $this->info('Found ' . count($menuFiles) . ' menu files:');
        
        foreach ($menuFiles as $file) {
            $this->line('- ' . $file->getFilename());
        }
        
        // Check for role-based menu component
        $roleBasedMenu = resource_path('views/components/role-based-menu.blade.php');
        if (File::exists($roleBasedMenu)) {
            $this->info('✓ Role-based menu component found');
        } else {
            $this->error('✗ Role-based menu component missing');
        }
        
        // Check for sidebar CSS
        $sidebarCss = resource_path('css/sidebar-menu.css');
        if (File::exists($sidebarCss)) {
            $this->info('✓ Sidebar CSS file found');
        } else {
            $this->error('✗ Sidebar CSS file missing');
        }
        
        // Check for documentation
        $documentation = base_path('MENU_STRUCTURE.md');
        if (File::exists($documentation)) {
            $this->info('✓ Menu structure documentation found');
        } else {
            $this->error('✗ Menu structure documentation missing');
        }
        
        // Check if nav-sidemenu includes role-based menu
        $navSidemenu = resource_path('views/components/nav-sidemenu.blade.php');
        if (File::exists($navSidemenu)) {
            $content = File::get($navSidemenu);
            if (strpos($content, 'role-based-menu') !== false) {
                $this->info('✓ Nav-sidemenu correctly includes role-based menu');
            } else {
                $this->error('✗ Nav-sidemenu does not include role-based menu');
            }
        } else {
            $this->error('✗ Nav-sidemenu file missing');
        }
        
        $this->info('✅ Menu structure test completed!');
        return 0;
    }
}