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
        Schema::table('broker_employees', function (Blueprint $table) {
            // Check and add columns only if they don't exist
            $columns = Schema::getColumnListing('broker_employees');
            
            // Contact information
            if (!in_array('email', $columns)) {
                $table->string('email')->nullable()->after('employee_number');
            }
            
            // Status and permissions
            if (!in_array('status', $columns)) {
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->after('employee_pin');
            }
            if (!in_array('permissions', $columns)) {
                $table->json('permissions')->nullable()->after('status');
            }
            
            // PIN management
            if (!in_array('pin_changed_on_first_login', $columns)) {
                $table->boolean('pin_changed_on_first_login')->default(false)->after('employee_pin');
            }
            if (!in_array('pin_reset_at', $columns)) {
                $table->timestamp('pin_reset_at')->nullable();
            }
            if (!in_array('pin_reset_by', $columns)) {
                $table->unsignedBigInteger('pin_reset_by')->nullable();
            }
            if (!in_array('failed_login_attempts', $columns)) {
                $table->integer('failed_login_attempts')->default(0);
            }
            if (!in_array('account_locked_until', $columns)) {
                $table->timestamp('account_locked_until')->nullable();
            }
            
            // Activity tracking
            if (!in_array('last_login_at', $columns)) {
                $table->timestamp('last_login_at')->nullable();
            }
            if (!in_array('activity_log', $columns)) {
                $table->json('activity_log')->nullable();
            }
            
            // Invite and onboarding
            if (!in_array('invite_sent', $columns)) {
                $table->boolean('invite_sent')->default(false);
            }
            if (!in_array('invite_sent_at', $columns)) {
                $table->timestamp('invite_sent_at')->nullable();
            }
            if (!in_array('onboarded_at', $columns)) {
                $table->timestamp('onboarded_at')->nullable();
            }
            
            // Notes
            if (!in_array('notes', $columns)) {
                $table->text('notes')->nullable();
            }
        });
        
        // Add foreign key separately
        Schema::table('broker_employees', function (Blueprint $table) {
            $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'broker_employees' AND COLUMN_NAME = 'pin_reset_by' AND REFERENCED_TABLE_NAME IS NOT NULL");
            if (empty($foreignKeys)) {
                $table->foreign('pin_reset_by')->references('id')->on('users')->onDelete('set null');
            }
        });
        
        // Add indexes separately
        Schema::table('broker_employees', function (Blueprint $table) {
            $indexes = DB::select("SHOW INDEX FROM broker_employees WHERE Key_name = 'broker_employees_status_index'");
            if (empty($indexes)) {
                $table->index('status');
            }
        });
        
        Schema::table('broker_employees', function (Blueprint $table) {
            $indexes = DB::select("SHOW INDEX FROM broker_employees WHERE Key_name = 'broker_employees_employee_number_index'");
            if (empty($indexes)) {
                $table->index('employee_number');
            }
        });
    }

    /**
     * Check if index exists.
     */
    protected function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $databaseName = $connection->getDatabaseName();
        $result = $connection->select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$index]);
        return count($result) > 0;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('broker_employees', function (Blueprint $table) {
            $table->dropForeign(['pin_reset_by']);
            if ($this->indexExists('broker_employees', 'broker_employees_status_index')) {
                $table->dropIndex(['status']);
            }
            if ($this->indexExists('broker_employees', 'broker_employees_employee_number_index')) {
                $table->dropIndex(['employee_number']);
            }
            
            $table->dropColumn([
                'email',
                'status',
                'permissions',
                'pin_changed_on_first_login',
                'pin_reset_at',
                'pin_reset_by',
                'failed_login_attempts',
                'account_locked_until',
                'last_login_at',
                'activity_log',
                'invite_sent',
                'invite_sent_at',
                'onboarded_at',
                'notes',
            ]);
        });
    }
};
