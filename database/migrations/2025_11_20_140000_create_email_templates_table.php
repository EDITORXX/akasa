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
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_key')->unique(); // 'broker_registration_admin', 'broker_verification_verified', etc.
            $table->string('template_name');
            $table->string('subject');
            $table->text('body'); // Rich HTML content
            $table->string('header_image')->nullable();
            $table->string('footer_image')->nullable();
            $table->text('footer_text')->nullable();
            $table->json('variables')->nullable(); // Available variables for this template
            $table->boolean('is_system_template')->default(false); // Pre-installed templates
            $table->timestamps();

            $table->index('template_key');
            $table->index('is_system_template');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_templates');
    }
};

