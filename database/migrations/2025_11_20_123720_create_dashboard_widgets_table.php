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
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();
            $table->string('widget_key')->unique(); // 'total_leads_chart', 'top_brokers_wins', etc.
            $table->string('widget_title');
            $table->enum('widget_type', [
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
            ])->default('doughnut');
            $table->string('data_source'); // 'leads_by_status', 'top_brokers_wins', 'top_brokers_visits', 'total_leads', 'booked_customers', 'lost_leads'
            $table->json('visible_to_roles')->nullable(); // ['admin', 'manager', 'broker', 'crm']
            $table->boolean('is_enabled')->default(true);
            $table->integer('display_order')->default(0);
            $table->integer('column_width')->default(3); // Bootstrap columns (1-12)
            $table->json('chart_config')->nullable(); // Colors, labels, max_value for gauge, etc.
            $table->json('filters')->nullable(); // Date range, status filters, etc.
            $table->string('icon')->nullable(); // Bootstrap icon class
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('is_enabled');
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_widgets');
    }
};
