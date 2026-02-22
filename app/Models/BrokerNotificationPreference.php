<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Broker Notification Preference Model
 */
class BrokerNotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'broker_id',
        'email_enabled',
        'sms_enabled',
        'in_app_enabled',
        'notify_registration_successful',
        'notify_verification_approved',
        'notify_verification_rejected',
        'notify_new_lead',
        'notify_direct_visit_assigned',
        'notify_lockin_expires_soon',
        'notify_employee_added',
        'notify_pin_reset',
        'daily_digest_enabled',
        'digest_time',
        'language',
    ];

    protected $casts = [
        'email_enabled' => 'boolean',
        'sms_enabled' => 'boolean',
        'in_app_enabled' => 'boolean',
        'notify_registration_successful' => 'boolean',
        'notify_verification_approved' => 'boolean',
        'notify_verification_rejected' => 'boolean',
        'notify_new_lead' => 'boolean',
        'notify_direct_visit_assigned' => 'boolean',
        'notify_lockin_expires_soon' => 'boolean',
        'notify_employee_added' => 'boolean',
        'notify_registration_pin' => 'boolean',
        'daily_digest_enabled' => 'boolean',
        'digest_time' => 'datetime',
    ];

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }
}

