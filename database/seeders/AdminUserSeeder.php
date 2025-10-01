<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Administrator user
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@tcc.edu',
            'password' => Hash::make('admin123'),
            'role' => 'Administrator',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        // Create sample registrar users
        User::create([
            'name' => 'John Registrar',
            'email' => 'registrar1@tcc.edu',
            'password' => Hash::make('registrar123'),
            'role' => 'Registrar',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        User::create([
            'name' => 'Jane Smith',
            'email' => 'registrar2@tcc.edu',
            'password' => Hash::make('registrar123'),
            'role' => 'Registrar',
            'status' => 'inactive',
            'email_verified_at' => now(),
        ]);
    }
}
