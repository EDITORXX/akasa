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
        Schema::create('lead_lock_in_configurations', function (Blueprint $table) {
            $table->id();
            $table->enum('level', ['global', 'broker', 'associate'])->default('global');
            $table->unsignedBigInteger('broker_id')->nullable(); // For broker-level config
            $table->unsignedBigInteger('associate_id')->nullable(); // For associate-level config
            $table->integer('lock_duration_days')->default(30); // Lock duration in days
            $table->enum('start_trigger', ['creation', 'first_contact', 'booking'])->default('creation');
            $table->boolean('allow_broker_override')->default(true); // Can broker override global?
            $table->boolean('allow_associate_override')->default(true); // Can associate override broker/global?
            $table->json('notification_lead_times')->nullable(); // [7, 3, 1] days before expiry
            $table->json('allowed_override_roles')->nullable(); // ['admin'] - roles that can force unlock
            $table->enum('merge_behavior', ['prefer_longer', 'prefer_target', 'manual'])->default('prefer_longer');
            $table->string('timezone', 50)->default('UTC');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('broker_id')->references('id')->on('brokers')->onDelete('cascade');
            $table->foreign('associate_id')->references('id')->on('broker_employees')->onDelete('cascade');
            $table->unique(['level', 'broker_id', 'associate_id']);
            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_lock_in_configurations');
    }
};
