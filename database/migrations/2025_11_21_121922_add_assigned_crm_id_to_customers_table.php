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
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('assigned_crm_id')->nullable()->after('assigned_manager_id');
            $table->unsignedBigInteger('assigned_broker_id')->nullable()->after('assigned_crm_id')->comment('Explicitly assigned broker (separate from broker_id which is lead source)');
            
            $table->foreign('assigned_crm_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('assigned_broker_id')->references('id')->on('users')->onDelete('set null');
            
            $table->index('assigned_crm_id');
            $table->index('assigned_broker_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['assigned_crm_id']);
            $table->dropForeign(['assigned_broker_id']);
            $table->dropIndex(['assigned_crm_id']);
            $table->dropIndex(['assigned_broker_id']);
            
            $table->dropColumn(['assigned_crm_id', 'assigned_broker_id']);
        });
    }
};
