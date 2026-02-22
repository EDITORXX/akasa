<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagerBrokerAssignment extends Model
{
    use HasFactory;

    protected $table = 'manager_broker_assignments';

    protected $fillable = [
        'broker_id',
        'manager_id',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    /**
     * Get the broker for this assignment.
     */
    public function broker()
    {
        return $this->belongsTo(Broker::class, 'broker_id');
    }

    /**
     * Get the manager for this assignment.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
