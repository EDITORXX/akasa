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
            $table->string('owner_name')->nullable()->after('company_name');
            $table->string('alternate_number', 20)->nullable()->after('contact_number');
            $table->string('documents_path')->nullable()->after('rera_reg_no');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->after('verification_status');
            $table->unsignedBigInteger('assigned_manager_id')->nullable()->after('status');
            $table->timestamp('last_activity_at')->nullable()->after('verified_at');
            
            $table->foreign('assigned_manager_id')->references('id')->on('users')->onDelete('set null');
            $table->index('status');
            $table->index('assigned_manager_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brokers', function (Blueprint $table) {
            $table->dropForeign(['assigned_manager_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['assigned_manager_id']);
            $table->dropColumn([
                'owner_name',
                'alternate_number',
                'documents_path',
                'status',
                'assigned_manager_id',
                'last_activity_at'
            ]);
        });
    }
};
