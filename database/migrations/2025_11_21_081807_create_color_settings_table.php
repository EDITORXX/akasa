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
        Schema::create('color_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique(); // e.g., 'header_text_color', 'primary_color'
            $table->string('setting_name'); // e.g., 'Header Text Color', 'Primary Color'
            $table->string('color_value'); // e.g., '#FFFFFF', '#D22027'
            $table->string('category')->default('general'); // general, header, buttons, links, etc.
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('color_settings');
    }
};
