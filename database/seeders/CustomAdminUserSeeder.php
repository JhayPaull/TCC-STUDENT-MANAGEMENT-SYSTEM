<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CustomAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Administrator user with specified credentials
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@student-system.com',
            'password' => Hash::make('password'),
            'role' => 'Administrator',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}