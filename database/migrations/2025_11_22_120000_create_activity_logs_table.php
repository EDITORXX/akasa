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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // User who performed the action
            $table->string('action_type'); // login, logout, create, update, delete, view, etc.
            $table->string('entity_type')->nullable(); // Customer, Broker, User, Settings, etc.
            $table->unsignedBigInteger('entity_id')->nullable(); // ID of the entity (lead_id, broker_id, etc.)
            $table->string('description'); // Human-readable description
            $table->json('old_values')->nullable(); // Old values before change (for updates)
            $table->json('new_values')->nullable(); // New values after change (for updates)
            $table->json('metadata')->nullable(); // Additional data (IP, user agent, request data, etc.)
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('request_url')->nullable();
            $table->string('request_method')->nullable(); // GET, POST, PUT, DELETE
            $table->string('status')->default('success'); // success, failed, warning, info
            $table->text('error_message')->nullable(); // Error message if action failed
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['user_id', 'created_at']);
            $table->index(['action_type', 'created_at']);
            $table->index(['entity_type', 'entity_id']);
            $table->index('created_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

