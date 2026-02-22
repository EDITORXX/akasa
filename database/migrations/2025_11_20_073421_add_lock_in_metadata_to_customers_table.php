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
            // Lock-in metadata
            $table->enum('lock_owner_type', ['associate', 'broker', 'system', 'manager'])->nullable()->after('lockin_end');
            $table->unsignedBigInteger('lock_owner_id')->nullable()->after('lock_owner_type');
            $table->string('lock_source')->nullable()->after('lock_owner_id'); // 'associate_policy', 'broker_default', 'global_default', 'manual_override'
            $table->integer('lock_effective_days')->nullable()->after('lock_source');
            $table->enum('lock_state', ['locked', 'expiring_soon', 'expired', 'unlocked'])->nullable()->after('lock_effective_days');
            $table->boolean('is_force_unlocked')->default(false)->after('lock_state');
            $table->unsignedBigInteger('force_unlocked_by')->nullable()->after('is_force_unlocked');
            $table->timestamp('force_unlocked_at')->nullable()->after('force_unlocked_by');
            $table->text('force_unlock_justification')->nullable()->after('force_unlocked_at');
            
            // Foreign keys
            $table->foreign('force_unlocked_by')->references('id')->on('users')->onDelete('set null');
            
            // Indexes
            $table->index('lock_state');
            $table->index(['lock_owner_type', 'lock_owner_id']);
            $table->index('lockin_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['force_unlocked_by']);
            $table->dropIndex(['lock_state']);
            $table->dropIndex(['lock_owner_type', 'lock_owner_id']);
            $table->dropIndex(['lockin_end']);
            
            $table->dropColumn([
                'lock_owner_type',
                'lock_owner_id',
                'lock_source',
                'lock_effective_days',
                'lock_state',
                'is_force_unlocked',
                'force_unlocked_by',
                'force_unlocked_at',
                'force_unlock_justification',
            ]);
        });
    }
};
