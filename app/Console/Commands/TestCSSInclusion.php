<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TestCSSInclusion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:css-inclusion';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test CSS file inclusion';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing CSS Inclusion...');
        
        // Check if manifest file exists
        $manifestPath = public_path('build/manifest.json');
        if (!File::exists($manifestPath)) {
            $this->error('Manifest file not found!');
            return 1;
        }
        
        $manifest = json_decode(File::get($manifestPath), true);
        
        // Check if app.css is in manifest
        if (isset($manifest['resources/css/app.css'])) {
            $this->info('✓ app.css found in manifest');
            $cssFile = $manifest['resources/css/app.css']['file'];
            $this->line("  CSS file: " . $cssFile);
        } else {
            $this->error('✗ app.css not found in manifest');
            return 1;
        }
        
        // Check if CSS file exists
        $cssPath = public_path('build/' . $cssFile);
        if (File::exists($cssPath)) {
            $this->info('✓ Compiled CSS file exists');
            
            // Check if it contains our sidebar styles
            $cssContent = File::get($cssPath);
            if (strpos($cssContent, 'side-menu__item') !== false) {
                $this->info('✓ Sidebar menu styles found in compiled CSS');
            } else {
                $this->warn('⚠ Sidebar menu styles not found in compiled CSS');
            }
        } else {
            $this->error('✗ Compiled CSS file does not exist');
            return 1;
        }
        
        // Check app.css imports
        $appCssPath = resource_path('css/app.css');
        if (File::exists($appCssPath)) {
            $appCssContent = File::get($appCssPath);
            if (strpos($appCssContent, "@import 'sidebar-menu.css';") !== false) {
                $this->info('✓ sidebar-menu.css imported in app.css');
            } else {
                $this->error('✗ sidebar-menu.css not imported in app.css');
            }
        }
        
        $this->info('✅ CSS inclusion test completed!');
        return 0;
    }
}