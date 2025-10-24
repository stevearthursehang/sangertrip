<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if super admin already exists
        if (User::where('email', 'admin@pasangtrip.com')->exists()) {
            $this->command->info('Super Admin already exists!');
            return;
        }

        // Create Super Admin User
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@pasangtrip.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        SuperAdmin::create([
            'user_id' => $superAdminUser->id,
            'full_name' => 'Super Administrator',
            'phone' => '08123456789',
        ]);

        $this->command->info('Super Admin created successfully!');
        $this->command->info('Email: admin@pasangtrip.com');
        $this->command->info('Password: password');
    }
}