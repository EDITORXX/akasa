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
        Schema::create('dashboard_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('layout_name')->unique();
            $table->text('description')->nullable();
            $table->json('widget_positions'); // Array of widget IDs with their positions
            $table->json('visible_to_roles')->nullable(); // ['admin', 'manager', 'broker', 'crm'] - if null, custom assignment
            $table->boolean('is_default')->default(false); // Default template
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('is_active');
            $table->index('is_default');
        });
        
        // Create pivot table for layout-user assignments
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_layout_assignments');
        Schema::dropIfExists('dashboard_layouts');
    }
};
