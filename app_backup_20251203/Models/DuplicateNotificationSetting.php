<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Duplicate Notification Setting Model
 * 
 * Stores configuration for duplicate lead notifications.
 */
class DuplicateNotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'notifications_enabled',
        'recipient_roles',
        'recipient_user_ids',
        'in_app_enabled',
        'email_enabled',
    ];

    protected $casts = [
        'notifications_enabled' => 'boolean',
        'recipient_roles' => 'array',
        'recipient_user_ids' => 'array',
        'in_app_enabled' => 'boolean',
        'email_enabled' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get or create the default setting.
     * 
     * @return DuplicateNotificationSetting
     */
    public static function getOrCreateDefault(): self
    {
        $setting = self::first();
        
        if (!$setting) {
            $setting = self::create([
                'notifications_enabled' => true,
                'recipient_roles' => ['manager', 'crm'],
                'recipient_user_ids' => [],
                'in_app_enabled' => true,
                'email_enabled' => true,
            ]);
        }
        
        return $setting;
    }
}

