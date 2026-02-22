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
        Schema::create('role_access_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('role'); // admin, manager, crm, broker, support
            $table->boolean('login_enabled')->default(true); // Can this role login?
            $table->json('allowed_modules')->nullable(); // Which modules/tabs are accessible
            $table->json('restricted_modules')->nullable(); // Which modules are explicitly blocked
            $table->text('notes')->nullable(); // Notes about this configuration
            $table->unsignedBigInteger('configured_by')->nullable(); // Support user who configured
            $table->timestamp('configured_at')->nullable();
            $table->timestamps();

            $table->unique('role');
            $table->foreign('configured_by')->references('id')->on('users')->onDelete('set null');
            $table->index('login_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_access_configurations');
    }
};

