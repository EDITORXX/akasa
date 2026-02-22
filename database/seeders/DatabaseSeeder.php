<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class, // Create Super Admin first
            AdminSeeder::class,
            TestUsersSeeder::class,
            AssociateFirmSeeder::class,
            FormConfigurationSeeder::class,
            DashboardWidgetSeeder::class,
            DashboardLayoutTemplateSeeder::class, // Default admin template
            EmailTemplateSeeder::class,
            EmailAutomationSeeder::class, // Email automations (broker approval, new customer, etc.)
            ReportTemplateSeeder::class, // Pre-built report templates
        ]);
    }
}