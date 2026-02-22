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
        Schema::create('lead_lock_in_audits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id'); // Lead ID
            $table->enum('event_type', [
                'lock_created',
                'lock_updated',
                'lock_expired',
                'force_unlocked',
                'lock_notification_sent',
                'lock_transferred',
                'lock_merged'
            ]);
            $table->unsignedBigInteger('actor_id')->nullable(); // User who performed action
            $table->string('actor_type')->nullable(); // 'user' or 'system'
            $table->enum('owner_type', ['associate', 'broker', 'system', 'manager'])->nullable();
            $table->unsignedBigInteger('owner_id')->nullable(); // Associate/Broker ID
            $table->integer('effective_days')->nullable();
            $table->timestamp('lock_start')->nullable();
            $table->timestamp('lock_expiry')->nullable();
            $table->string('lock_source')->nullable(); // 'associate_policy', 'broker_default', 'global_default', 'manual_override'
            $table->text('justification')->nullable(); // For force unlock
            $table->text('description')->nullable(); // Human-readable description
            $table->json('metadata')->nullable(); // Additional data
            $table->enum('notification_status', ['pending', 'sent', 'failed'])->nullable();
            $table->text('notification_failure_reason')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('actor_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['customer_id', 'event_type']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_lock_in_audits');
    }
};
