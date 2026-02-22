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
        // MySQL doesn't support ALTER ENUM directly, so we need to use raw SQL
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'manager', 'broker', 'crm', 'support') DEFAULT 'crm'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove support role from enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'manager', 'broker', 'crm') DEFAULT 'crm'");
    }
};
