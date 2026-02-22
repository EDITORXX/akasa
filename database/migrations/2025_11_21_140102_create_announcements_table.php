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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->text('description')->nullable();
            
            // Recipients
            $table->json('recipient_roles')->nullable(); // ['admin', 'manager', 'broker', 'crm']
            $table->json('recipient_user_ids')->nullable(); // Specific user IDs
            $table->json('recipient_broker_ids')->nullable(); // Specific broker IDs
            
            // Publishing
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            
            // Popup Settings
            $table->boolean('popup_enabled')->default(false);
            $table->enum('popup_frequency', [
                'once',           // Show once
                'n_times',        // Show N times
                'next_n_logins',  // Show on next N logins
                'every_x_hours',  // Show every X hours
                'until_acknowledged' // Show until user acknowledges
            ])->nullable();
            $table->integer('popup_frequency_value')->nullable(); // N or X value
            $table->integer('popup_max_shows_per_user')->nullable(); // Per-user limit override
            $table->boolean('popup_sticky_until_acknowledged')->default(false); // High priority
            $table->timestamp('popup_start_datetime')->nullable(); // Schedule window start
            $table->timestamp('popup_end_datetime')->nullable(); // Schedule window end
            
            // Notification & Email
            $table->boolean('send_notification')->default(true); // Show in bell/notification
            $table->boolean('send_email')->default(false);
            
            // Creator
            $table->unsignedBigInteger('created_by');
            $table->string('created_by_role'); // admin, manager, crm
            
            // Reset tracking when announcement updated
            $table->boolean('reset_tracking_on_update')->default(false);
            
            $table->timestamps();
            
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index('status');
            $table->index('published_at');
            $table->index('expires_at');
            $table->index('popup_enabled');
            $table->index('popup_frequency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};