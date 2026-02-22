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
        // Add layout_locked column to dashboard_widgets if it doesn't exist
        if (Schema::hasTable('dashboard_widgets') && !Schema::hasColumn('dashboard_widgets', 'layout_locked')) {
            Schema::table('dashboard_widgets', function (Blueprint $table) {
                $table->boolean('layout_locked')->default(false)->after('use_custom_position')->comment('If true, widgets cannot be dragged/dropped in layout designer');
            });
        }
        
        // Add dashboard_layout_locked setting to general_settings table (key-value structure)
        if (Schema::hasTable('general_settings')) {
            \DB::table('general_settings')->updateOrInsert(
                ['setting_key' => 'dashboard_layout_locked'],
                [
                    'setting_name' => 'Dashboard Layout Locked',
                    'setting_value' => '0',
                    'description' => 'If enabled, all dashboard layouts are locked and cannot be edited via drag-and-drop',
                    'is_enabled' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->dropColumn('layout_locked');
        });
        
        // Remove dashboard_layout_locked setting from general_settings
        if (Schema::hasTable('general_settings')) {
            \DB::table('general_settings')->where('setting_key', 'dashboard_layout_locked')->delete();
        }
    }
};
