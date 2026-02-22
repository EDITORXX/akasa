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
            // Contact information
            $table->string('email')->nullable()->after('client_contact_number');
            $table->string('alternate_contact', 20)->nullable()->after('email');
            
            // Budget details
            $table->decimal('budget_min', 15, 2)->nullable()->after('client_budget');
            $table->decimal('budget_max', 15, 2)->nullable()->after('budget_min');
            $table->string('budget_currency', 10)->default('INR')->after('budget_max');
            $table->text('budget_note')->nullable()->after('budget_currency');
            
            // Location preferences
            $table->string('preferred_locality')->nullable()->after('current_living_city');
            
            // Multiple images support (JSON)
            $table->json('images')->nullable()->after('image_path');
            $table->json('image_thumbnails')->nullable()->after('images');
            
            // Assignment details
            $table->text('assignment_reason')->nullable()->after('assigned_at');
            $table->enum('assignment_mode', ['form', 'weighted', 'random', 'broker_referral', 'auto'])->nullable()->after('assignment_reason');
            
            // Duplicate detection
            $table->enum('duplicate_confidence', ['high', 'medium', 'low'])->nullable()->after('duplicate_checked_at');
            $table->text('duplicate_match_details')->nullable()->after('duplicate_confidence');
            $table->boolean('is_false_positive')->default(false)->after('duplicate_match_details');
            
            // Lead source tracking
            $table->enum('lead_source', ['admin', 'broker', 'employee', 'crm', 'public', 'public_form', 'walk_in'])->nullable()->after('submitted_by');
            $table->string('referral_code')->nullable()->after('lead_source');
            
            // Privacy & audit
            $table->json('phone_view_log')->nullable()->after('is_expired');
            $table->json('activity_log')->nullable()->after('phone_view_log');
            
            // Indexes
            $table->index('email');
            $table->index('lead_source');
            $table->index('duplicate_confidence');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropIndex(['lead_source']);
            $table->dropIndex(['duplicate_confidence']);
            
            $table->dropColumn([
                'email',
                'alternate_contact',
                'budget_min',
                'budget_max',
                'budget_currency',
                'budget_note',
                'preferred_locality',
                'images',
                'image_thumbnails',
                'assignment_reason',
                'assignment_mode',
                'duplicate_confidence',
                'duplicate_match_details',
                'is_false_positive',
                'lead_source',
                'referral_code',
                'phone_view_log',
                'activity_log',
            ]);
        });
    }
};
