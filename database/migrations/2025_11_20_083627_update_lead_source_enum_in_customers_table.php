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
        // Update the enum to include 'public_form'
        DB::statement("ALTER TABLE `customers` MODIFY COLUMN `lead_source` ENUM('admin', 'broker', 'employee', 'crm', 'public', 'public_form', 'walk_in') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE `customers` MODIFY COLUMN `lead_source` ENUM('admin', 'broker', 'employee', 'crm', 'public', 'walk_in') NULL");
    }
};
