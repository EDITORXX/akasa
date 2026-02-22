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
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->integer('position_x')->nullable()->after('column_width'); // X position in pixels for drag-and-drop
            $table->integer('position_y')->nullable()->after('position_x'); // Y position in pixels for drag-and-drop
            $table->boolean('use_custom_position')->default(false)->after('position_y'); // Whether to use custom position or grid layout
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->dropColumn(['position_x', 'position_y', 'use_custom_position']);
        });
    }
};
