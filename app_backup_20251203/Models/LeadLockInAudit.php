<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Lead Lock-In Audit Model
 * 
 * Tracks all lock-in related events for audit trail.
 */
class LeadLockInAudit extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'event_type',
        'actor_id',
        'actor_type',
        'owner_type',
        'owner_id',
        'effective_days',
        'lock_start',
        'lock_expiry',
        'lock_source',
        'justification',
        'description',
        'metadata',
        'notification_status',
        'notification_failure_reason',
    ];

    protected $casts = [
        'metadata' => 'array',
        'lock_start' => 'datetime',
        'lock_expiry' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}

