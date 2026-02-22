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
        Schema::create('support_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('support_user_id'); // Support user who performed action
            $table->string('action_type'); // view, update, create, delete
            $table->string('module_name'); // Which settings module (e.g., 'lock_in_settings', 'notification_settings')
            $table->string('entity_type')->nullable(); // What was changed (e.g., 'LockInConfiguration')
            $table->unsignedBigInteger('entity_id')->nullable(); // ID of changed entity
            $table->text('description'); // Human-readable description
            $table->json('old_values')->nullable(); // Old values (masked if sensitive)
            $table->json('new_values')->nullable(); // New values (masked if sensitive)
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('request_url')->nullable();
            $table->string('request_method')->nullable();
            $table->enum('status', ['success', 'failed', 'blocked'])->default('success');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->foreign('support_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['support_user_id', 'created_at']);
            $table->index(['module_name', 'created_at']);
            $table->index('action_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_activity_logs');
    }
};

