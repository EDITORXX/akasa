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
        Schema::create('announcement_user_tracking', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('announcement_id');
            $table->unsignedBigInteger('user_id');
            
            // Tracking
            $table->integer('shows_sent')->default(0); // Number of times shown to this user
            $table->timestamp('last_shown_at')->nullable(); // Last time popup was shown
            $table->timestamp('first_shown_at')->nullable(); // First time popup was shown
            $table->timestamp('acknowledged_at')->nullable(); // When user acknowledged
            $table->timestamp('remind_later_at')->nullable(); // When user clicked "Remind me later"
            
            // For login-based frequency
            $table->integer('login_count_shown')->default(0); // How many logins have shown this
            
            // Status
            $table->boolean('is_acknowledged')->default(false);
            $table->boolean('is_dismissed')->default(false); // User dismissed (won't show again)
            
            $table->timestamps();
            
            $table->foreign('announcement_id')->references('id')->on('announcements')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Unique constraint: one tracking record per announcement per user
            $table->unique(['announcement_id', 'user_id']);
            $table->index('user_id');
            $table->index('announcement_id');
            $table->index('last_shown_at');
            $table->index('is_acknowledged');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcement_user_tracking');
    }
};