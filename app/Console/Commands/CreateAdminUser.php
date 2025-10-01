<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=admin@student-system.com} {--password=admin123} {--name=Administrator}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an administrator user account';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');
        $name = $this->option('name');

        // Check if admin already exists
        if (User::where('email', $email)->exists()) {
            $this->error("Admin user with email {$email} already exists!");
            return 1;
        }

        // Create admin user
        $admin = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'Administrator',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->info('Administrator user created successfully!');
        $this->line('Email: ' . $email);
        $this->line('Password: ' . $password);
        $this->line('Role: Administrator');
        $this->line('Status: Active');
        
        return 0;
    }
}
