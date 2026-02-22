<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Customer Model (Leads)
 * 
 * Maps to the existing 'customers' table in the database.
 * This table stores all customer leads/registrations.
 * 
 * Table: customers
 * Primary Key: id
 * 
 * Relationships:
 * - broker(): BelongsTo Broker
 * - employee(): BelongsTo BrokerEmployee
 * - submittedBy(): BelongsTo User (who submitted this lead)
 * - statusHistory(): HasMany LeadStatusHistory
 * - duplicateOf(): BelongsTo Customer (if this is a duplicate)
 * - duplicates(): HasMany Customer (leads that are duplicates of this one)
 * - assignedManager(): BelongsTo User (manager assigned for direct visits)
 */
class Customer extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Using existing table name exactly as it is in the database.
     */
    protected $table = 'customers';

    /**
     * The attributes that are mass assignable.
     * These fields can be filled when creating/updating a customer.
     */
    protected $fillable = [
        'registration_type',
        'is_direct_visit',
        'assigned_manager_id',
        'assigned_crm_id',
        'assigned_broker_id',
        'direct_visit_source',
        'assigned_at',
        'employee_name',
        'client_name',
        'client_contact_number',
        'phone_normalized',
        'email',
        'alternate_contact',
        'occupation',
        'current_living_city',
        'preferred_locality',
        'visit_date',
        'image_path',
        'images',
        'image_thumbnails',
        'preferred_size',
        'client_budget',
        'budget_min',
        'budget_max',
        'budget_currency',
        'budget_note',
        'finalize_time_period',
        'purpose',
        'remark',
        'broker_id',
        'employee_id',
        'submitted_by',
        'lead_source',
        'referral_code',
        'status',
        'is_duplicate',
        'duplicate_of_lead_id',
        'duplicate_checked_at',
        'duplicate_confidence',
        'duplicate_match_details',
        'is_false_positive',
        'assignment_reason',
        'assignment_mode',
        'lockin_start',
        'lockin_end',
        'is_expired',
        'lock_owner_type',
        'lock_owner_id',
        'lock_source',
        'lock_effective_days',
        'lock_state',
        'is_force_unlocked',
        'force_unlocked_by',
        'force_unlocked_at',
        'force_unlock_justification',
        'phone_view_log',
        'activity_log',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'visit_date' => 'date',
        'client_budget' => 'decimal:2',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'is_direct_visit' => 'boolean',
        'is_duplicate' => 'boolean',
        'is_expired' => 'boolean',
        'is_false_positive' => 'boolean',
        'images' => 'array',
        'image_thumbnails' => 'array',
        'phone_view_log' => 'array',
        'activity_log' => 'array',
        'assigned_at' => 'datetime',
        'duplicate_checked_at' => 'datetime',
        'lockin_start' => 'datetime',
        'lockin_end' => 'datetime',
        'force_unlocked_at' => 'datetime',
        'is_force_unlocked' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the broker associated with this customer.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function broker()
    {
        return $this->belongsTo(Broker::class, 'broker_id');
    }

    /**
     * Get the employee associated with this customer.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee()
    {
        return $this->belongsTo(BrokerEmployee::class, 'employee_id');
    }

    /**
     * Get the user who submitted this customer.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Get the status history for this customer.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function statusHistory()
    {
        return $this->hasMany(LeadStatusHistory::class, 'customer_id');
    }

    /**
     * Get the original lead if this is a duplicate.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function duplicateOf()
    {
        return $this->belongsTo(Customer::class, 'duplicate_of_lead_id');
    }

    /**
     * Get all leads that are duplicates of this one.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function duplicates()
    {
        return $this->hasMany(Customer::class, 'duplicate_of_lead_id');
    }

    /**
     * Get the manager assigned for direct visits.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function assignedManager()
    {
        return $this->belongsTo(User::class, 'assigned_manager_id');
    }

    /**
     * Get the CRM user assigned to this lead.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function assignedCrm()
    {
        return $this->belongsTo(User::class, 'assigned_crm_id');
    }

    /**
     * Get the broker user assigned to this lead (explicit assignment).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function assignedBroker()
    {
        return $this->belongsTo(User::class, 'assigned_broker_id');
    }

    /**
     * Get lock-in audits for this customer.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function lockInAudits()
    {
        return $this->hasMany(LeadLockInAudit::class, 'customer_id');
    }

    /**
     * Get the user who force unlocked this lead.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function forceUnlockedBy()
    {
        return $this->belongsTo(User::class, 'force_unlocked_by');
    }

    /**
     * Check if lead is currently locked.
     * 
     * @return bool
     */
    public function isLocked()
    {
        if (!$this->lockin_end) {
            return false;
        }
        
        return now()->lt($this->lockin_end) && !$this->is_force_unlocked;
    }

    /**
     * Check if lock is expiring soon.
     * 
     * @param int $days Number of days threshold
     * @return bool
     */
    public function isExpiringSoon(int $days = 3)
    {
        if (!$this->lockin_end || !$this->isLocked()) {
            return false;
        }
        
        $daysUntilExpiry = now()->diffInDays($this->lockin_end, false);
        return $daysUntilExpiry >= 0 && $daysUntilExpiry <= $days;
    }

    /**
     * Get days until lock expiry.
     * 
     * @return int|null
     */
    public function getDaysUntilExpiry()
    {
        if (!$this->lockin_end) {
            return null;
        }
        
        $days = now()->diffInDays($this->lockin_end, false);
        return $days >= 0 ? $days : null;
    }

    /**
     * Check if lock-in period has expired.
     * 
     * @return bool
     */
    public function isExpired()
    {
        // Check if explicitly marked as expired
        if ($this->is_expired) {
            return true;
        }
        
        // Check if lockin_end date has passed
        if ($this->lockin_end) {
            return now()->gte($this->lockin_end);
        }
        
        // Check calculated end date from lockin_start and lock_effective_days
        if ($this->lockin_start && $this->lock_effective_days) {
            $calculatedEndDate = $this->lockin_start->copy()->addDays($this->lock_effective_days);
            return now()->gte($calculatedEndDate);
        }
        
        // Check calculated end date from visit_date and lock_effective_days
        if ($this->visit_date && $this->lock_effective_days) {
            $calculatedEndDate = \Carbon\Carbon::parse($this->visit_date)->addDays($this->lock_effective_days);
            return now()->gte($calculatedEndDate);
        }
        
        return false;
    }

    /**
     * Scope to filter non-duplicate leads.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotDuplicate($query)
    {
        return $query->where('is_duplicate', false);
    }

    /**
     * Scope to filter duplicate leads.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDuplicate($query)
    {
        return $query->where('is_duplicate', true);
    }

    /**
     * Scope to filter direct visits.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDirectVisit($query)
    {
        return $query->where('is_direct_visit', true);
    }

    /**
     * Scope a query to only include customers visible to the given user.
     * 
     * Visibility Rules:
     * 1. Admin: Sees everything (all leads)
     * 2. Manager: Sees assigned leads + direct visit assigned + own brokers' leads
     * 3. Broker: Sees only assigned leads (assigned by Admin/Manager or direct visits)
     * 4. CRM: Sees only CRM-assigned leads
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \App\Models\User $user
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        // 1. Super Admin, Admin and CRM: Sees everything (full access, no restrictions)
        // This matches CustomerPolicy which allows Admin and CRM to view all
        if ($user->isSuperAdmin() || $user->isAdmin() || $user->isCrm()) {
            return $query;
        }

        // 2. Manager: Sees assigned leads + direct visit assigned + own brokers' leads
        if ($user->isManager()) {
            // Get assigned broker IDs from both pivot table and direct assignment
            $assignedBrokerIds = \Illuminate\Support\Facades\DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            
            // Also get brokers with direct assigned_manager_id
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            
            // Merge both lists (ensure unique)
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            
            // Build query: 
            // - Direct Visit leads assigned to manager (assigned_manager_id = manager_id AND is_direct_visit = true)
            // - OR Leads from assigned brokers (broker_id IN assigned_broker_ids) - ONLY if brokers are actually assigned
            return $query->where(function ($q) use ($user, $allAssignedBrokerIds) {
                // Direct Visit leads assigned to this manager
                $q->where(function($directQuery) use ($user) {
                    $directQuery->where('assigned_manager_id', $user->id)
                               ->where('is_direct_visit', true);
                });
                
                // OR leads from assigned brokers (ONLY if brokers are actually assigned)
                if (!empty($allAssignedBrokerIds)) {
                    $q->orWhereIn('broker_id', $allAssignedBrokerIds);
                }
            });
        }

        // 3. Broker: Sees assigned leads
        // - All leads with broker_id matching their broker (maintains backward compatibility)
        // - Leads explicitly assigned by Admin/Manager (assigned_broker_id = broker_user_id)
        if ($user->isBroker()) {
            $brokerId = $user->broker_id;
            
            return $query->where(function ($q) use ($user, $brokerId) {
                // Main check: All leads with broker_id matching this broker (backward compatibility)
                if ($brokerId) {
                    $q->where('broker_id', $brokerId);
                }
                
                // OR Leads explicitly assigned to this broker user (assigned by Admin/Manager)
                $q->orWhere('assigned_broker_id', $user->id);
            });
        }

        // Employee: Only their own leads
        if ($user->isEmployee()) {
            $employee = $user->employee;
            if ($employee) {
                return $query->where('employee_id', $employee->id);
            }
            return $query->whereRaw('FALSE'); // No employee record
        }

        // No visibility for other roles by default
        return $query->whereRaw('FALSE');
    }

    /**
     * Human-friendly label for stored budget currency.
     *
     * @return string|null
     */
    public function getBudgetCurrencyLabelAttribute(): ?string
    {
        $currency = strtolower($this->budget_currency ?? '');

        if ($currency === '' || $currency === 'inr') {
            return null;
        }

        $map = [
            'lakh' => 'Lakh',
            'lakhs' => 'Lakh',
            'lac' => 'Lakh',
            'lacs' => 'Lakh',
            'cr' => 'Cr',
            'crore' => 'Cr',
            'crores' => 'Cr',
        ];

        return $map[$currency] ?? ($this->budget_currency ? ucfirst($this->budget_currency) : null);
    }

    /**
     * Formatted budget string with currency unit (e.g., ₹50 Lakh).
     *
     * @return string|null
     */
    public function getFormattedBudgetAttribute(): ?string
    {
        if ($this->client_budget === null) {
            return null;
        }

        $budget = (float) $this->client_budget;
        $formattedNumber = $this->formatBudgetNumber($budget);
        $unit = $this->budget_currency_label;

        return '₹' . $formattedNumber . ($unit ? ' ' . $unit : '');
    }

    /**
     * Format numeric budget with trimmed decimals.
     *
     * @param float $value
     * @return string
     */
    protected function formatBudgetNumber(float $value): string
    {
        $hasDecimals = fmod($value, 1) !== 0.0;
        $formatted = number_format($value, $hasDecimals ? 2 : 0, '.', ',');

        if ($hasDecimals) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }

        return $formatted;
    }
}

