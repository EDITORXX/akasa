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
        Schema::create('admin_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('section')->unique(); // e.g., 'lockin_settings', 'user_management', 'color_settings'
            $table->string('section_label'); // Display name: 'Lock-In Settings', 'User Management', etc.
            $table->json('allowed_actions')->nullable(); // Array of allowed actions/features within section
            $table->json('allowed_features')->nullable(); // Array of specific features that can be accessed
            $table->boolean('is_enabled')->default(true); // Whether this section is accessible to Admin
            $table->text('description')->nullable(); // Description of what this section contains
            $table->integer('created_by')->nullable(); // Super Admin who configured this
            $table->integer('updated_by')->nullable(); // Super Admin who last updated this
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_permissions');
    }
};
