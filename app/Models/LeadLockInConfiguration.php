<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Lead Lock-In Configuration Model
 * 
 * Stores lock-in settings at global, broker, or associate level.
 */
class LeadLockInConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'broker_id',
        'associate_id',
        'lock_duration_days',
        'start_trigger',
        'allow_broker_override',
        'allow_associate_override',
        'notification_lead_times',
        'allowed_override_roles',
        'merge_behavior',
        'timezone',
        'is_active',
    ];

    protected $casts = [
        'notification_lead_times' => 'array',
        'allowed_override_roles' => 'array',
        'allow_broker_override' => 'boolean',
        'allow_associate_override' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function associate()
    {
        return $this->belongsTo(BrokerEmployee::class, 'associate_id');
    }
}

