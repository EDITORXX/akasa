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
        // Check if assignments table already exists in dashboard_layouts migration
        if (!Schema::hasTable('dashboard_layout_assignments')) {
            Schema::create('dashboard_layout_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('layout_id')->constrained('dashboard_layouts')->onDelete('cascade');
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
                $table->string('role')->nullable(); // If user_id is null, assign to all users with this role
                $table->timestamps();
                
                $table->unique(['layout_id', 'user_id']);
                $table->unique(['layout_id', 'role']);
                $table->index('user_id');
                $table->index('role');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_layout_assignments');
    }
};
