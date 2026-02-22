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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('phone_number', 20)->nullable();
            $table->string('pin', 10)->nullable();
            $table->enum('role', ['admin', 'manager', 'broker', 'crm'])->default('crm');
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->unsignedBigInteger('broker_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // assigned_by foreign key will be added after users table exists
            // broker_id foreign key will be added after brokers table exists
            $table->index('role');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

