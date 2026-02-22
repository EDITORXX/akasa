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
        Schema::table('brokers', function (Blueprint $table) {
            if (!Schema::hasColumn('brokers', 'logo')) {
                $table->string('logo')->nullable()->after('documents_path');
            }
            if (!Schema::hasColumn('brokers', 'photo')) {
                $table->string('photo')->nullable()->after('logo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brokers', function (Blueprint $table) {
            if (Schema::hasColumn('brokers', 'logo')) {
                $table->dropColumn('logo');
            }
            if (Schema::hasColumn('brokers', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }
};
