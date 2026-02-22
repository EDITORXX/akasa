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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('registration_type')->nullable();
            $table->boolean('is_direct_visit')->default(false);
            $table->unsignedBigInteger('assigned_manager_id')->nullable();
            $table->string('direct_visit_source')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('client_name');
            $table->string('client_contact_number', 20);
            $table->string('phone_normalized', 20)->nullable();
            $table->string('occupation')->nullable();
            $table->string('current_living_city')->nullable();
            $table->date('visit_date')->nullable();
            $table->string('image_path')->nullable();
            $table->string('preferred_size')->nullable();
            $table->decimal('client_budget', 15, 2)->nullable();
            $table->string('finalize_time_period')->nullable();
            $table->string('purpose')->nullable();
            $table->text('remark')->nullable();
            $table->unsignedBigInteger('broker_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->string('status')->default('new'); // New leads should start in 'new' status to follow proper workflow
            $table->boolean('is_duplicate')->default(false);
            $table->unsignedBigInteger('duplicate_of_lead_id')->nullable();
            $table->timestamp('duplicate_checked_at')->nullable();
            $table->timestamp('lockin_start')->nullable();
            $table->timestamp('lockin_end')->nullable();
            $table->boolean('is_expired')->default(false);
            $table->timestamps();

            $table->foreign('broker_id')->references('id')->on('brokers')->onDelete('set null');
            $table->foreign('employee_id')->references('id')->on('broker_employees')->onDelete('set null');
            $table->foreign('submitted_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('assigned_manager_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('duplicate_of_lead_id')->references('id')->on('customers')->onDelete('set null');
            $table->index('status');
            $table->index('is_duplicate');
            $table->index('is_direct_visit');
            $table->index('phone_normalized');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

