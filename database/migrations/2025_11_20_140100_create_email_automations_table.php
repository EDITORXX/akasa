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
        Schema::create('email_automations', function (Blueprint $table) {
            $table->id();
            $table->string('automation_key')->unique(); // 'broker_registration', 'broker_verification', etc.
            $table->string('automation_name');
            $table->text('description')->nullable();
            $table->enum('trigger_type', [
                'broker_registered',
                'broker_verified',
                'broker_rejected',
                'site_visit_created',
                'customer_lock_in_reminder',
                'customer_won',
                'customer_lost',
                'rate_revision_broker',
                'rate_revision_customer_alert',
                'custom'
            ]);
            $table->json('trigger_conditions')->nullable(); // Additional conditions
            $table->unsignedBigInteger('email_template_id');
            $table->json('recipients')->nullable(); // ['admin', 'broker', 'customer', 'custom_emails']
            $table->json('recipient_roles')->nullable(); // ['admin', 'manager', 'broker', 'crm']
            $table->json('custom_recipients')->nullable(); // Custom email addresses
            $table->boolean('is_enabled')->default(true);
            $table->boolean('is_system_automation')->default(false); // Pre-installed automations
            $table->integer('priority')->default(0); // Execution order
            $table->timestamps();

            $table->foreign('email_template_id')->references('id')->on('email_templates')->onDelete('cascade');
            $table->index('trigger_type');
            $table->index('is_enabled');
            $table->index('is_system_automation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_automations');
    }
};

