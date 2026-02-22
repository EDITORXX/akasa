<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Broker Notification Model
 */
class BrokerNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'broker_id',
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'channel',
        'status',
        'sent_at',
        'read_at',
        'failure_reason',
        'retry_count',
    ];

    protected $casts = [
        'data' => 'array',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead()
    {
        $this->update(['read_at' => now(), 'status' => 'read']);
    }
}

