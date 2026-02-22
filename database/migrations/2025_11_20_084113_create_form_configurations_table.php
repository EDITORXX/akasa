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
        Schema::create('form_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('form_type'); // 'customer_registration', 'broker_registration'
            $table->string('field_key'); // 'client_name', 'contact_number', etc.
            $table->string('field_label');
            $table->string('field_type'); // 'text', 'email', 'tel', 'select', 'textarea', 'date', 'file'
            $table->boolean('is_required')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->integer('display_order')->default(0);
            $table->text('placeholder')->nullable();
            $table->text('help_text')->nullable();
            $table->json('options')->nullable(); // For select/dropdown fields
            $table->json('validation_rules')->nullable(); // Custom validation
            $table->string('section')->nullable(); // 'basic_info', 'contact_details', etc.
            $table->string('default_value')->nullable();
            $table->timestamps();

            $table->unique(['form_type', 'field_key']);
            $table->index('form_type');
            $table->index('section');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_configurations');
    }
};
