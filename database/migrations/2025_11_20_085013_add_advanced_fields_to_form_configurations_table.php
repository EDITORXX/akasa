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
        Schema::table('form_configurations', function (Blueprint $table) {
            // Advanced component configuration
            $table->json('conditional_logic')->nullable()->after('default_value')->comment('Show/hide based on other fields');
            $table->decimal('min_value', 15, 2)->nullable()->after('conditional_logic');
            $table->decimal('max_value', 15, 2)->nullable()->after('min_value');
            $table->decimal('step_value', 10, 2)->nullable()->after('max_value')->default(1);
            $table->string('accept_file_types')->nullable()->after('step_value')->comment('e.g., image/*, .pdf,.doc');
            $table->integer('max_file_size')->nullable()->after('accept_file_types')->comment('Max file size in KB');
            $table->boolean('allow_multiple')->default(false)->after('max_file_size');
            $table->json('component_config')->nullable()->after('allow_multiple')->comment('Component-specific settings');
            $table->string('icon')->nullable()->after('component_config')->comment('Icon class for field');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('form_configurations', function (Blueprint $table) {
            $table->dropColumn([
                'conditional_logic',
                'min_value',
                'max_value',
                'step_value',
                'accept_file_types',
                'max_file_size',
                'allow_multiple',
                'component_config',
                'icon',
            ]);
        });
    }
};
