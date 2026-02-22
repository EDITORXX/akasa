<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Broker Model
 * 
 * Maps to the existing 'brokers' table in the database.
 * This table stores broker/associate information.
 * 
 * Table: brokers
 * Primary Key: id
 * 
 * Relationships:
 * - user(): BelongsTo User (the user account for this broker)
 * - verifiedBy(): BelongsTo User (who verified this broker)
 * - employees(): HasMany BrokerEmployee
 * - customers(): HasMany Customer (leads from this broker)
 * - managerAssignments(): BelongsToMany User (managers assigned to this broker)
 */
class Broker extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     * Using existing table name exactly as it is in the database.
     */
    protected $table = 'brokers';

    /**
     * The attributes that are mass assignable.
     * These fields can be filled when creating/updating a broker.
     */
    protected $fillable = [
        'registration_type',
        'company_name',
        'aadhar_number',
        'pan_number',
        'photo',
        'owner_name',
        'address',
        'contact_number',
        'alternate_number',
        'account_details',
        'gst',
        'email',
        'rera_reg_no',
        'documents_path',
        'logo',
        'photo',
        'user_id',
        'verification_status',
        'status',
        // 'assigned_manager_id' removed from fillable to prevent mass assignment bypass
        // Manager assignment must be done through assignManager() method for security
        'verified_by',
        'verified_at',
        'last_activity_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'verified_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user account associated with this broker.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the user who verified this broker.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get all employees for this broker.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employees()
    {
        return $this->hasMany(BrokerEmployee::class, 'broker_id');
    }

    /**
     * Get all customers (leads) from this broker.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function customers()
    {
        return $this->hasMany(Customer::class, 'broker_id');
    }

    /**
     * Get the assigned manager for this broker.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function assignedManager()
    {
        return $this->belongsTo(User::class, 'assigned_manager_id');
    }

    /**
     * Get all managers assigned to this broker (through pivot table).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function managerAssignments()
    {
        return $this->belongsToMany(User::class, 'manager_broker_assignments', 'broker_id', 'manager_id')
            ->withTimestamps('assigned_at');
    }

    /**
     * Scope to filter pending brokers.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('verification_status', 'pending');
    }

    /**
     * Scope to filter verified brokers.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'verified');
    }

    /**
     * Check if broker is verified.
     * 
     * @return bool
     */
    public function isVerified()
    {
        return $this->verification_status === 'verified';
    }

    /**
     * Scope: Filter brokers visible to a user based on their role.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVisibleTo($query, User $user)
    {
        // Super Admin, Admin and CRM can see all
        if ($user->isSuperAdmin() || $user->isAdmin() || $user->isCrm()) {
            return $query;
        }
        
        // Manager can see ONLY assigned brokers
        if ($user->isManager()) {
            // Get brokers assigned via pivot table (manager_broker_assignments)
            $assignedBrokerIds = \Illuminate\Support\Facades\DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            
            // Also get brokers with direct assigned_manager_id
            $directAssignedBrokerIds = static::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            
            // Merge both lists (ensure unique)
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            
            // If no brokers are assigned, return empty result (manager sees nothing)
            if (empty($allAssignedBrokerIds)) {
                return $query->whereRaw('1 = 0'); // Return empty result
            }
            
            // Return only assigned brokers
            return $query->whereIn('id', $allAssignedBrokerIds);
        }
        
        // Broker can see only their own
        if ($user->isBroker() && $user->broker_id) {
            return $query->where('id', $user->broker_id);
        }
        
        // Default: no access
        return $query->whereRaw('1 = 0');
    }
}

