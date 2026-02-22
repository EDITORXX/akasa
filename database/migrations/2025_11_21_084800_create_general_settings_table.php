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
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique(); // 'phone_masking_enabled', etc.
            $table->string('setting_name'); // 'Phone Number Masking'
            $table->text('setting_value')->nullable(); // '1' or '0'
            $table->text('description')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        // Insert default phone masking setting
        DB::table('general_settings')->insert([
            'setting_key' => 'phone_masking_enabled',
            'setting_name' => 'Phone Number Masking',
            'setting_value' => '0', // Disabled by default
            'description' => 'Enable phone number masking for Manager and CRM users. Mask format: 98xxxxx210 (shows first 2 and last 3 digits)',
            'is_enabled' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
