<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Super Admin Seeder
 * 
 * Creates default Super Admin user during system installation.
 */
class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if Super Admin already exists
        $existingSuperAdmin = DB::table('users')
            ->where('role', 'super_admin')
            ->first();

        if ($existingSuperAdmin) {
            $this->command->info('Super Admin user already exists. Skipping creation.');
            return;
        }

        // Create default Super Admin user
        DB::table('users')->insert([
            'username' => 'superadmin',
            'phone_number' => '9999999999',
            'email' => 'superadmin@system.com',
            'pin' => '1234', // Should be changed on first login
            'role' => 'super_admin',
            'assigned_by' => null,
            'broker_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Super Admin user created successfully!');
        $this->command->info('Username: superadmin');
        $this->command->info('Phone: 9999999999');
        $this->command->info('PIN: 1234 (Please change on first login)');
        $this->command->warn('⚠️  IMPORTANT: Change the default PIN immediately after first login!');
    }
}

