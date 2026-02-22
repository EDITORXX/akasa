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
        Schema::create('announcement_settings', function (Blueprint $table) {
            $table->id();
            
            // Global Controls
            $table->boolean('announcements_module_enabled')->default(true);
            $table->boolean('popup_feature_enabled')->default(true);
            
            // Who can create announcements
            $table->json('allowed_creator_roles')->nullable(); // ['admin', 'manager', 'crm']
            
            // Who can use popup settings
            $table->enum('popup_settings_access', ['all_creators', 'admin_only', 'admin_manager'])->default('all_creators');
            
            // Default popup behavior
            $table->enum('default_popup_frequency', [
                'once',
                'n_times',
                'next_n_logins',
                'every_x_hours',
                'until_acknowledged'
            ])->default('once');
            $table->integer('default_popup_frequency_value')->default(1);
            
            // Global limits
            $table->integer('global_max_shows_per_user')->nullable(); // Max shows per user across all announcements
            $table->integer('min_interval_between_popups_minutes')->default(60); // Min time between popups (default 1 hour)
            
            // Default email behavior
            $table->boolean('default_send_email')->default(false);
            
            // Per-role defaults (stored as JSON)
            $table->json('per_role_defaults')->nullable(); // e.g., {"broker": {"popup_frequency": "once"}}
            
            $table->timestamps();
        });
        
        // Insert default settings
        DB::table('announcement_settings')->insert([
            'announcements_module_enabled' => true,
            'popup_feature_enabled' => true,
            'allowed_creator_roles' => json_encode(['admin', 'manager', 'crm']),
            'popup_settings_access' => 'all_creators',
            'default_popup_frequency' => 'once',
            'default_popup_frequency_value' => 1,
            'global_max_shows_per_user' => null,
            'min_interval_between_popups_minutes' => 60,
            'default_send_email' => false,
            'per_role_defaults' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcement_settings');
    }
};