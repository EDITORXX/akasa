<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('brokers', function (Blueprint $table) {
            // Check if columns exist before adding
            if (!Schema::hasColumn('brokers', 'aadhar_number')) {
                $table->string('aadhar_number', 12)->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('brokers', 'pan_number')) {
                $table->string('pan_number', 10)->nullable()->after('company_name');
            }
            // Photo column might already exist, check before adding
            if (!Schema::hasColumn('brokers', 'photo')) {
                $table->string('photo')->nullable()->after('pan_number'); // Individual photo path
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brokers', function (Blueprint $table) {
            $table->dropColumn(['aadhar_number', 'pan_number', 'photo']);
        });
    }
};
