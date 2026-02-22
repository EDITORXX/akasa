<?php

namespace App\Services;

use App\Models\DuplicateNotificationSetting;

/**
 * Duplicate Notification Configuration Service
 * 
 * Manages duplicate notification settings.
 */
class DuplicateNotificationConfigurationService
{
    /**
     * Get or create the configuration.
     * 
     * @return DuplicateNotificationSetting
     */
    public function getConfiguration(): DuplicateNotificationSetting
    {
        return DuplicateNotificationSetting::getOrCreateDefault();
    }

    /**
     * Update the configuration.
     * 
     * @param array $data
     * @return DuplicateNotificationSetting
     */
    public function updateConfiguration(array $data): DuplicateNotificationSetting
    {
        $setting = $this->getConfiguration();
        
        $setting->update([
            'notifications_enabled' => $data['notifications_enabled'] ?? $setting->notifications_enabled,
            'recipient_roles' => $data['recipient_roles'] ?? $setting->recipient_roles,
            'recipient_user_ids' => $data['recipient_user_ids'] ?? $setting->recipient_user_ids,
            'in_app_enabled' => $data['in_app_enabled'] ?? $setting->in_app_enabled,
            'email_enabled' => $data['email_enabled'] ?? $setting->email_enabled,
        ]);
        
        return $setting->fresh();
    }

    /**
     * Check if notifications are enabled.
     * 
     * @return bool
     */
    public function isEnabled(): bool
    {
        $config = $this->getConfiguration();
        return $config->notifications_enabled;
    }

    /**
     * Get recipient roles.
     * 
     * @return array
     */
    public function getRecipientRoles(): array
    {
        $config = $this->getConfiguration();
        return $config->recipient_roles ?? [];
    }

    /**
     * Get recipient user IDs.
     * 
     * @return array
     */
    public function getRecipientUserIds(): array
    {
        $config = $this->getConfiguration();
        return $config->recipient_user_ids ?? [];
    }
}

