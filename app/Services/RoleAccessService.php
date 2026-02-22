<?php

namespace App\Services;

use App\Models\RoleAccessConfiguration;
use App\Models\User;

/**
 * Role Access Service
 * 
 * Manages role-based access control and module permissions.
 */
class RoleAccessService
{
    /**
     * Get configuration for a role.
     * 
     * @param string $role
     * @return RoleAccessConfiguration
     */
    public function getConfiguration(string $role): RoleAccessConfiguration
    {
        return RoleAccessConfiguration::getForRole($role);
    }

    /**
     * Check if a role can login.
     * 
     * @param string $role
     * @return array ['allowed' => bool, 'message' => string]
     */
    public function canRoleLogin(string $role): array
    {
        // Super Admin can always login (cannot be disabled)
        if ($role === 'super_admin') {
            return [
                'allowed' => true,
                'message' => 'Access granted.',
            ];
        }

        $config = $this->getConfiguration($role);

        if (!$config->login_enabled) {
            return [
                'allowed' => false,
                'message' => 'Login for ' . ucfirst($role) . ' role is currently disabled. Please contact administrator.',
            ];
        }

        return [
            'allowed' => true,
            'message' => 'Access granted.',
        ];
    }

    /**
     * Check if user can access a module.
     * 
     * @param User $user
     * @param string $moduleName
     * @return bool
     */
    public function canAccessModule(User $user, string $moduleName): bool
    {
        // Super Admin can always access all modules (bypass all checks)
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Dashboard is always accessible (special case)
        if ($moduleName === 'dashboard') {
            $config = $this->getConfiguration($user->role);
            return $config->login_enabled; // Only check if login is enabled
        }

        $config = $this->getConfiguration($user->role);
        return $config->canAccessModule($moduleName);
    }

    /**
     * Get accessible modules for a role.
     * 
     * @param string $role
     * @return array
     */
    public function getAccessibleModules(string $role): array
    {
        $config = $this->getConfiguration($role);
        
        if (!$config->login_enabled) {
            return [];
        }

        $modules = $config->allowed_modules ?? [];
        
        // Always ensure dashboard is included
        if (!in_array('dashboard', $modules)) {
            $modules[] = 'dashboard';
        }

        return $modules;
    }

    /**
     * Update role configuration.
     * 
     * @param string $role
     * @param array $data
     * @param int|null $configuredBy Support user ID
     * @return RoleAccessConfiguration
     */
    public function updateConfiguration(string $role, array $data, ?int $configuredBy = null): RoleAccessConfiguration
    {
        $config = $this->getConfiguration($role);

        $config->update([
            'login_enabled' => $data['login_enabled'] ?? $config->login_enabled,
            'allowed_modules' => $data['allowed_modules'] ?? $config->allowed_modules,
            'restricted_modules' => $data['restricted_modules'] ?? $config->restricted_modules,
            'notes' => $data['notes'] ?? $config->notes,
            'configured_by' => $configuredBy ?? $config->configured_by,
            'configured_at' => $configuredBy ? now() : $config->configured_at,
        ]);

        // Log activity
        $this->logActivity($configuredBy, 'role_access_updated', "Role access configuration updated for {$role}", [
            'role' => $role,
            'login_enabled' => $config->login_enabled,
            'allowed_modules' => $config->allowed_modules,
        ]);

        return $config->fresh();
    }

    /**
     * Get all available modules.
     * 
     * @return array
     */
    public function getAvailableModules(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'leads' => 'Leads',
            'visits' => 'Visits',
            'reports' => 'Reports',
            'brokers' => 'Channel Partners',
            'settings' => 'Settings',
            'support_dashboard' => 'Support Dashboard',
            'role_access_management' => 'Role Access Management',
        ];
    }

    /**
     * Get all available roles.
     * 
     * @return array
     */
    public function getAvailableRoles(): array
    {
        return [
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'manager' => 'Manager',
            'crm' => 'CRM',
            'broker' => 'Channel Partner',
            'support' => 'Support',
        ];
    }

    /**
     * Log activity.
     * 
     * @param int|null $userId
     * @param string $actionType
     * @param string $description
     * @param array|null $metadata
     * @return void
     */
    protected function logActivity(?int $userId, string $actionType, string $description, ?array $metadata = null): void
    {
        if ($userId) {
            $activityLogService = app(\App\Services\ActivityLogService::class);
            
            $activityLogService->log(
                $actionType,
                $description,
                'RoleAccessConfiguration',
                null,
                null,
                null,
                $metadata,
                'success',
                null,
                $userId
            );
        }
    }
}

