<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * BrokerEmployee Model
 * 
 * Maps to the existing 'broker_employees' table in the database.
 * This table stores employees/associates working under brokers.
 * 
 * Table: broker_employees
 * Primary Key: id
 * 
 * Relationships:
 * - broker(): BelongsTo Broker
 * - user(): BelongsTo User (if employee has a user account)
 * - customers(): HasMany Customer (leads submitted by this employee)
 */
class BrokerEmployee extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Using existing table name exactly as it is in the database.
     */
    protected $table = 'broker_employees';

    /**
     * The attributes that are mass assignable.
     * These fields can be filled when creating/updating an employee.
     */
    protected $fillable = [
        'broker_id',
        'employee_name',
        'employee_number',
        'email',
        'employee_pin',
        'user_id',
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
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'employee_pin',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'permissions' => 'array',
        'activity_log' => 'array',
        'pin_changed_on_first_login' => 'boolean',
        'invite_sent' => 'boolean',
        'pin_reset_at' => 'datetime',
        'account_locked_until' => 'datetime',
        'last_login_at' => 'datetime',
        'invite_sent_at' => 'datetime',
        'onboarded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the broker this employee belongs to.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function broker()
    {
        return $this->belongsTo(Broker::class, 'broker_id');
    }

    /**
     * Get the user account associated with this employee (if exists).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the user who reset the PIN.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pinResetBy()
    {
        return $this->belongsTo(User::class, 'pin_reset_by');
    }

    /**
     * Get all customers (leads) submitted by this employee.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function customers()
    {
        return $this->hasMany(Customer::class, 'employee_id');
    }
}

