<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_name',
        'template_key',
        'description',
        'selected_columns',
        'filters',
        'grouping',
        'aggregations',
        'sorting',
        'visibility',
        'shared_with_roles',
        'created_by',
        'is_prebuilt',
        'schedule_frequency',
        'schedule_cron',
        'schedule_recipients',
        'last_run_at',
        'next_run_at',
        'default_format',
        'include_photos',
        'include_full_notes',
    ];

    protected $casts = [
        'selected_columns' => 'array',
        'filters' => 'array',
        'grouping' => 'array',
        'aggregations' => 'array',
        'sorting' => 'array',
        'shared_with_roles' => 'array',
        'schedule_recipients' => 'array',
        'is_prebuilt' => 'boolean',
        'include_photos' => 'boolean',
        'include_full_notes' => 'boolean',
        'last_run_at' => 'datetime',
        'next_run_at' => 'datetime',
    ];

    /**
     * Get the user who created this report.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all executions of this report.
     */
    public function executions()
    {
        return $this->hasMany(ReportExecution::class);
    }

    /**
     * Check if user can access this report.
     */
    public function canAccess(User $user): bool
    {
        // Admin can access all reports
        if ($user->isAdmin()) {
            return true;
        }
        
        // Pre-built templates are accessible based on shared_with_roles
        if ($this->is_prebuilt) {
            if (empty($this->shared_with_roles)) {
                // If no role restriction, allow admin, manager, crm, broker
                return in_array($user->role, ['admin', 'manager', 'crm', 'broker']);
            }
            return in_array($user->role, $this->shared_with_roles);
        }

        // Private reports only by creator
        if ($this->visibility === 'private') {
            return $this->created_by === $user->id;
        }

        // Team reports - same role or admin
        if ($this->visibility === 'team') {
            return $this->created_by === $user->id || 
                   $user->role === 'admin' || 
                   ($this->creator && $user->role === $this->creator->role);
        }

        // Global reports - all can access
        if ($this->visibility === 'global') {
            return true;
        }

        return false;
    }

    /**
     * Get available columns for report builder.
     */
    public static function getAvailableColumns(): array
    {
        return [
            // Basic Info
            'visit_id' => ['label' => 'Visit ID', 'type' => 'number', 'category' => 'basic'],
            'registration_date' => ['label' => 'Registration Date', 'type' => 'date', 'category' => 'basic'],
            'created_at' => ['label' => 'Created At', 'type' => 'datetime', 'category' => 'basic'],
            'visit_date' => ['label' => 'Visit Date', 'type' => 'date', 'category' => 'basic'],
            'visit_time' => ['label' => 'Visit Time', 'type' => 'time', 'category' => 'basic'],
            'project_name' => ['label' => 'Project / Property Name', 'type' => 'string', 'category' => 'basic'],
            'unit_tower' => ['label' => 'Unit / Tower / Floor / Unit No.', 'type' => 'string', 'category' => 'basic'],
            
            // Customer Info
            'customer_name' => ['label' => 'Customer Name', 'type' => 'string', 'category' => 'customer'],
            'customer_mobile' => ['label' => 'Customer Mobile', 'type' => 'string', 'category' => 'customer'],
            'customer_email' => ['label' => 'Customer Email', 'type' => 'string', 'category' => 'customer'],
            'customer_source' => ['label' => 'Customer Source', 'type' => 'string', 'category' => 'customer'],
            'lead_owner' => ['label' => 'Lead Owner', 'type' => 'string', 'category' => 'customer'],
            
            // Broker / Agent Info
            'broker_name' => ['label' => 'Channel Partner Name', 'type' => 'string', 'category' => 'broker'],
            'broker_id' => ['label' => 'Channel Partner ID', 'type' => 'number', 'category' => 'broker'],
            'assigned_agent' => ['label' => 'Assigned Agent', 'type' => 'string', 'category' => 'broker'],
            'agent_mobile' => ['label' => 'Agent Mobile', 'type' => 'string', 'category' => 'broker'],
            
            // Visit Status & Outcome
            'visit_status' => ['label' => 'Visit Status', 'type' => 'string', 'category' => 'status'],
            'follow_up_required' => ['label' => 'Follow-up Required', 'type' => 'boolean', 'category' => 'status'],
            'visit_result' => ['label' => 'Visit Result', 'type' => 'string', 'category' => 'status'],
            'booking_id' => ['label' => 'Booking ID', 'type' => 'string', 'category' => 'status'],
            
            // Logistics & Meta
            'created_by_user' => ['label' => 'Created By', 'type' => 'string', 'category' => 'meta'],
            'location_visited' => ['label' => 'Location Visited', 'type' => 'string', 'category' => 'meta'],
            'remarks' => ['label' => 'Remarks / Notes', 'type' => 'text', 'category' => 'meta'],
            'photos_count' => ['label' => 'Photos Attached (Count)', 'type' => 'number', 'category' => 'meta'],
            'lead_age_days' => ['label' => 'Lead Age (Days)', 'type' => 'number', 'category' => 'meta'],
            'next_follow_up_date' => ['label' => 'Next Follow-up Date', 'type' => 'date', 'category' => 'meta'],
            
            // Financial
            'quoted_rate' => ['label' => 'Quoted Rate / Price', 'type' => 'decimal', 'category' => 'financial'],
            'discount_offered' => ['label' => 'Discount Offered', 'type' => 'decimal', 'category' => 'financial'],
            'booking_amount' => ['label' => 'Booking Amount', 'type' => 'decimal', 'category' => 'financial'],
        ];
    }
}
