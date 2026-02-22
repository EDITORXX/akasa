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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('template_name');
            $table->string('template_key')->unique()->nullable(); // For pre-built templates
            $table->text('description')->nullable();
            
            // Template configuration (JSON)
            $table->json('selected_columns'); // Array of column names
            $table->json('filters')->nullable(); // Filter conditions
            $table->json('grouping')->nullable(); // Group by settings
            $table->json('aggregations')->nullable(); // Count, sum, avg, etc.
            $table->json('sorting')->nullable(); // Sort order
            
            // Access control
            $table->enum('visibility', ['private', 'team', 'global'])->default('private');
            $table->json('shared_with_roles')->nullable(); // ['admin', 'manager', 'broker', 'crm']
            $table->unsignedBigInteger('created_by'); // User ID who created
            $table->boolean('is_prebuilt')->default(false); // Pre-built template flag
            
            // Scheduling
            $table->enum('schedule_frequency', ['none', 'daily', 'weekly', 'monthly', 'custom'])->default('none');
            $table->string('schedule_cron')->nullable(); // For custom schedules
            $table->json('schedule_recipients')->nullable(); // Email addresses
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('next_run_at')->nullable();
            
            // Export settings
            $table->enum('default_format', ['csv', 'xlsx', 'pdf', 'print'])->default('csv');
            $table->boolean('include_photos')->default(false);
            $table->boolean('include_full_notes')->default(false);
            
            $table->timestamps();
            
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index('template_key');
            $table->index('created_by');
            $table->index('visibility');
        });
        
        // Report execution logs
        Schema::create('report_executions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('report_id');
            $table->unsignedBigInteger('executed_by');
            $table->json('filters_used')->nullable();
            $table->enum('format', ['csv', 'xlsx', 'pdf', 'print']);
            $table->string('file_path')->nullable();
            $table->integer('record_count')->default(0);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            
            $table->foreign('report_id')->references('id')->on('reports')->onDelete('cascade');
            $table->foreign('executed_by')->references('id')->on('users')->onDelete('cascade');
            $table->index('report_id');
            $table->index('executed_by');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_executions');
        Schema::dropIfExists('reports');
    }
};
