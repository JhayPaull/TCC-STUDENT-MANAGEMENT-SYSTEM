<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdministratorUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the Administrator user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if administrator already exists
        $existingAdmin = User::where('role', 'Administrator')->first();
        
        if ($existingAdmin) {
            $this->info('Administrator user already exists: ' . $existingAdmin->email);
            return;
        }

        // Create the administrator user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@tcc.edu',
            'password' => Hash::make('admin123'),
            'role' => 'Administrator',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->info('Administrator user created successfully!');
        $this->info('Email: admin@tcc.edu');
        $this->info('Password: admin123');
        $this->info('You can also login with: Name = "Administrator", Password = "admin123"');
    }
}