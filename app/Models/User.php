<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * 
 * Maps to the existing 'users' table in the database.
 * This table stores all users: admin, manager, broker, and crm roles.
 * 
 * Table: users
 * Primary Key: id
 * 
 * Relationships:
 * - broker(): BelongsTo Broker (if user is a broker)
 * - assignedBy(): BelongsTo User (who assigned this user)
 * - brokerEmployees(): HasMany BrokerEmployee (if user is a broker)
 * - customers(): HasMany Customer (leads submitted by this user)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The table associated with the model.
     * Using existing table name exactly as it is in the database.
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     * These fields can be filled when creating/updating a user.
     */
    protected $fillable = [
        'username',
        'name',
        'phone_number',
        'email',
        'pin',
        'profile_picture',
        'role',
        'assigned_by',
        'broker_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * PIN is hidden for security (though it's stored as plain text in old system).
     */
    protected $hidden = [
        'pin',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the broker associated with this user (if user is a broker).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function broker()
    {
        return $this->belongsTo(Broker::class, 'broker_id');
    }

    /**
     * Get the user who assigned this user.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get all broker employees for this user (if user is a broker).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function brokerEmployees()
    {
        return $this->hasMany(BrokerEmployee::class, 'user_id');
    }

    /**
     * Get all customers (leads) submitted by this user.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function customers()
    {
        return $this->hasMany(Customer::class, 'submitted_by');
    }

    /**
     * Check if user has a specific role.
     * 
     * @param string $role
     * @return bool
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user is admin.
     * 
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is manager.
     * 
     * @return bool
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user is broker.
     * 
     * @return bool
     */
    public function isBroker()
    {
        return $this->role === 'broker';
    }

    /**
     * Check if user is CRM.
     * 
     * @return bool
     */
    public function isCrm()
    {
        return $this->role === 'crm';
    }

    /**
     * Check if user is Support.
     * 
     * @return bool
     */
    public function isSupport()
    {
        return $this->role === 'support';
    }

    /**
     * Check if user is Super Admin.
     * 
     * @return bool
     */
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if user is employee.
     * 
     * @return bool
     */
    public function isEmployee()
    {
        return $this->role === 'employee';
    }

    /**
     * Get the employee record for this user (if user is an employee).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function employee()
    {
        return $this->hasOne(BrokerEmployee::class, 'user_id');
    }

    /**
     * Get brokers assigned to this manager.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function assignedBrokers()
    {
        return $this->belongsToMany(Broker::class, 'manager_broker_assignments', 'manager_id', 'broker_id')
            ->withTimestamps();
    }
}

