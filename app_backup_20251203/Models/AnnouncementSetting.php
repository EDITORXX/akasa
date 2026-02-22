<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'announcements_module_enabled',
        'popup_feature_enabled',
        'allowed_creator_roles',
        'popup_settings_access',
        'default_popup_frequency',
        'default_popup_frequency_value',
        'global_max_shows_per_user',
        'min_interval_between_popups_minutes',
        'default_send_email',
        'per_role_defaults',
    ];

    protected $casts = [
        'announcements_module_enabled' => 'boolean',
        'popup_feature_enabled' => 'boolean',
        'allowed_creator_roles' => 'array',
        'per_role_defaults' => 'array',
        'default_popup_frequency_value' => 'integer',
        'global_max_shows_per_user' => 'integer',
        'min_interval_between_popups_minutes' => 'integer',
        'default_send_email' => 'boolean',
    ];

    /**
     * Get the single settings record (there should only be one).
     */
    public static function getSettings()
    {
        return static::first() ?? static::create([
            'announcements_module_enabled' => true,
            'popup_feature_enabled' => true,
            'allowed_creator_roles' => ['admin', 'manager', 'crm'],
            'popup_settings_access' => 'all_creators',
            'default_popup_frequency' => 'once',
            'default_popup_frequency_value' => 1,
            'global_max_shows_per_user' => null,
            'min_interval_between_popups_minutes' => 60,
            'default_send_email' => false,
            'per_role_defaults' => null,
        ]);
    }

    /**
     * Check if announcements module is enabled.
     */
    public static function isModuleEnabled(): bool
    {
        return static::getSettings()->announcements_module_enabled;
    }

    /**
     * Check if popup feature is enabled.
     */
    public static function isPopupEnabled(): bool
    {
        return static::getSettings()->popup_feature_enabled;
    }

    /**
     * Check if user role can create announcements.
     */
    public static function canCreate($role): bool
    {
        $settings = static::getSettings();
        return in_array($role, $settings->allowed_creator_roles ?? []);
    }

    /**
     * Check if user role can use popup settings.
     */
    public static function canUsePopupSettings($role): bool
    {
        $settings = static::getSettings();
        
        if (!$settings->popup_feature_enabled) {
            return false;
        }

        switch ($settings->popup_settings_access) {
            case 'all_creators':
                return static::canCreate($role);
            case 'admin_only':
                return $role === 'admin';
            case 'admin_manager':
                return in_array($role, ['admin', 'manager']);
            default:
                return false;
        }
    }
}