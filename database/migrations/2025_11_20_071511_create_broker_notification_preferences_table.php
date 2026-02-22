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
        Schema::create('broker_notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('broker_id')->unique();
            $table->boolean('email_enabled')->default(true);
            $table->boolean('sms_enabled')->default(false);
            $table->boolean('in_app_enabled')->default(true);
            
            // Event-specific preferences
            $table->boolean('notify_registration_successful')->default(true);
            $table->boolean('notify_verification_approved')->default(true);
            $table->boolean('notify_verification_rejected')->default(true);
            $table->boolean('notify_new_lead')->default(true);
            $table->boolean('notify_direct_visit_assigned')->default(true);
            $table->boolean('notify_lockin_expires_soon')->default(true);
            $table->boolean('notify_employee_added')->default(true);
            $table->boolean('notify_pin_reset')->default(true);
            
            // Digest preferences
            $table->boolean('daily_digest_enabled')->default(false);
            $table->time('digest_time')->default('09:00');
            
            // Language preference
            $table->string('language', 10)->default('en');
            
            $table->timestamps();

            $table->foreign('broker_id')->references('id')->on('brokers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broker_notification_preferences');
    }
};
