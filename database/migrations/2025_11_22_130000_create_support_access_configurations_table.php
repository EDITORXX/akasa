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
        Schema::create('support_access_configurations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(false); // Master toggle
            $table->date('start_date')->nullable(); // Access start date
            $table->date('end_date')->nullable(); // Access end date
            $table->json('allowed_modules')->nullable(); // List of allowed settings modules
            $table->text('notes')->nullable(); // Admin notes about this access
            $table->unsignedBigInteger('enabled_by')->nullable(); // Admin who enabled
            $table->timestamp('enabled_at')->nullable(); // When enabled
            $table->unsignedBigInteger('disabled_by')->nullable(); // Admin who disabled
            $table->timestamp('disabled_at')->nullable(); // When disabled
            $table->enum('status', ['active', 'expired', 'disabled'])->default('disabled');
            $table->timestamps();

            $table->foreign('enabled_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('disabled_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['is_enabled', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_access_configurations');
    }
};

