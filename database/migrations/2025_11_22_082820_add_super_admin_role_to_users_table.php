<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add super_admin to role enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'manager', 'broker', 'crm', 'support', 'super_admin') DEFAULT 'crm'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove super_admin from enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'manager', 'broker', 'crm', 'support') DEFAULT 'crm'");
    }
};

