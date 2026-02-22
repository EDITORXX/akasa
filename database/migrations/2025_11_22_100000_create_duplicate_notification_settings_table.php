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
        Schema::create('duplicate_notification_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('notifications_enabled')->default(true);
            $table->json('recipient_roles')->nullable(); // Array of roles: ['manager', 'crm', 'admin', 'broker']
            $table->json('recipient_user_ids')->nullable(); // Array of specific user IDs
            $table->boolean('in_app_enabled')->default(true);
            $table->boolean('email_enabled')->default(true);
            $table->timestamps();

            $table->index('notifications_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('duplicate_notification_settings');
    }
};

