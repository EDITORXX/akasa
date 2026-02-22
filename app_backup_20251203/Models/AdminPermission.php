<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Admin Permission Model
 * 
 * Controls which sections and features Admin users can access.
 * Configured by Super Admin.
 */
class AdminPermission extends Model
{
    protected $fillable = [
        'section',
        'section_label',
        'allowed_actions',
        'allowed_features',
        'is_enabled',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'allowed_actions' => 'array',
        'allowed_features' => 'array',
        'is_enabled' => 'boolean',
    ];

    /**
     * Get permission for a specific section.
     * 
     * @param string $section
     * @return AdminPermission|null
     */
    public static function getForSection(string $section): ?self
    {
        return static::where('section', $section)->first();
    }

    /**
     * Check if a specific action is allowed in this section.
     * 
     * @param string $action
     * @return bool
     */
    public function canPerformAction(string $action): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        // If no actions specified, allow all (for backward compatibility)
        if (empty($this->allowed_actions)) {
            return true;
        }

        return in_array($action, $this->allowed_actions);
    }

    /**
     * Check if a specific feature is accessible.
     * 
     * @param string $feature
     * @return bool
     */
    public function canAccessFeature(string $feature): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        // If no features specified, allow all (for backward compatibility)
        if (empty($this->allowed_features)) {
            return true;
        }

        return in_array($feature, $this->allowed_features);
    }

    /**
     * Get all available sections with their configuration.
     * 
     * @return array
     */
    public static function getAvailableSections(): array
    {
        return [
            'lockin_settings' => [
                'label' => 'Lock-In Configuration',
                'description' => 'Configure lock-in periods, triggers, and broker-specific settings',
                'default_actions' => ['view', 'update_global', 'update_broker', 'view_broker_settings'],
                'default_features' => ['global_settings', 'broker_settings', 'notification_settings'],
            ],
            'duplicate_notification_settings' => [
                'label' => 'Duplicate Notification Settings',
                'description' => 'Configure duplicate lead detection and notification recipients',
                'default_actions' => ['view', 'update', 'configure_recipients'],
                'default_features' => ['duplicate_detection', 'email_notifications', 'in_app_notifications'],
            ],
            'color_settings' => [
                'label' => 'Color Settings',
                'description' => 'Configure system colors, themes, and UI appearance',
                'default_actions' => ['view', 'update', 'update_bulk', 'reset'],
                'default_features' => ['primary_colors', 'header_colors', 'theme_customization'],
            ],
            'user_management' => [
                'label' => 'User Management',
                'description' => 'Create, edit, and manage user accounts (Admin, Manager, CRM, Support)',
                'default_actions' => ['view', 'create', 'update', 'delete', 'activate', 'deactivate'],
                'default_features' => ['user_list', 'user_creation', 'user_editing', 'role_assignment'],
            ],
            'general_settings' => [
                'label' => 'General Settings',
                'description' => 'System-wide settings like phone masking, feature flags, etc.',
                'default_actions' => ['view', 'update'],
                'default_features' => ['phone_masking', 'feature_flags', 'system_configuration'],
            ],
            'form_configuration' => [
                'label' => 'Form Configuration',
                'description' => 'Configure registration forms for customers and brokers',
                'default_actions' => ['view', 'create_field', 'update_field', 'delete_field', 'toggle_visibility', 'reorder'],
                'default_features' => ['customer_registration_form', 'broker_registration_form', 'field_management'],
            ],
            'email_automations' => [
                'label' => 'Email Automations',
                'description' => 'Configure automated email triggers and templates',
                'default_actions' => ['view', 'create', 'update', 'delete', 'activate', 'deactivate'],
                'default_features' => ['automation_rules', 'email_templates', 'trigger_management'],
            ],
            'email_templates' => [
                'label' => 'Email Templates',
                'description' => 'Manage email templates for various system notifications',
                'default_actions' => ['view', 'create', 'update', 'delete', 'preview'],
                'default_features' => ['template_editor', 'template_preview', 'variable_management'],
            ],
            'activity_logs' => [
                'label' => 'Activity Logs',
                'description' => 'View and monitor system activity logs',
                'default_actions' => ['view', 'view_details', 'filter', 'export'],
                'default_features' => ['log_viewing', 'log_filtering', 'log_export'],
            ],
            'support_access' => [
                'label' => 'Support Access Management',
                'description' => 'Configure time-bound technical support access',
                'default_actions' => ['view', 'enable', 'disable', 'view_logs'],
                'default_features' => ['access_configuration', 'module_selection', 'time_management'],
            ],
            'role_access_management' => [
                'label' => 'Role Access Management',
                'description' => 'Configure module access and login permissions for each role',
                'default_actions' => ['view', 'update_role', 'toggle_login', 'configure_modules'],
                'default_features' => ['role_configuration', 'module_access', 'login_control'],
            ],
        ];
    }
}
