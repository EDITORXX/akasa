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
        // Modify enum to include 'comparison' widget type
        // MySQL doesn't support ALTER ENUM directly, so we need to use raw SQL
        DB::statement("ALTER TABLE dashboard_widgets MODIFY COLUMN widget_type ENUM(
            'bar', 
            'line', 
            'pie', 
            'doughnut', 
            'area', 
            'funnel', 
            'radar', 
            'heatmap', 
            'gauge', 
            'stacked_bar', 
            'combo',
            'card',
            'table',
            'comparison'
        ) DEFAULT 'doughnut'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'comparison' from enum
        DB::statement("ALTER TABLE dashboard_widgets MODIFY COLUMN widget_type ENUM(
            'bar', 
            'line', 
            'pie', 
            'doughnut', 
            'area', 
            'funnel', 
            'radar', 
            'heatmap', 
            'gauge', 
            'stacked_bar', 
            'combo',
            'card',
            'table'
        ) DEFAULT 'doughnut'");
    }
};
