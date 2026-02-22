<?php

namespace App\Services;

use App\Models\AdminPermission;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Admin Permission Service
 * 
 * Manages and checks Admin user permissions configured by Super Admin.
 */
class AdminPermissionService
{
    /**
     * Check if Admin user can access a section.
     * 
     * @param User $user
     * @param string $section
     * @return bool
     */
    public function canAccessSection(User $user, string $section): bool
    {
        // Super Admin bypasses all checks
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only applies to Admin users
        if (!$user->isAdmin()) {
            return false;
        }

        $permission = $this->getPermission($section);

        // If no permission record exists, allow access (backward compatibility)
        if (!$permission) {
            return true;
        }

        return $permission->is_enabled;
    }

    /**
     * Check if Admin user can perform a specific action in a section.
     * 
     * @param User $user
     * @param string $section
     * @param string $action
     * @return bool
     */
    public function canPerformAction(User $user, string $section, string $action): bool
    {
        // Super Admin bypasses all checks
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only applies to Admin users
        if (!$user->isAdmin()) {
            return false;
        }

        $permission = $this->getPermission($section);

        // If no permission record exists, allow action (backward compatibility)
        if (!$permission) {
            return true;
        }

        return $permission->canPerformAction($action);
    }

    /**
     * Check if Admin user can access a specific feature in a section.
     * 
     * @param User $user
     * @param string $section
     * @param string $feature
     * @return bool
     */
    public function canAccessFeature(User $user, string $section, string $feature): bool
    {
        // Super Admin bypasses all checks
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Only applies to Admin users
        if (!$user->isAdmin()) {
            return false;
        }

        $permission = $this->getPermission($section);

        // If no permission record exists, allow feature (backward compatibility)
        if (!$permission) {
            return true;
        }

        return $permission->canAccessFeature($feature);
    }

    /**
     * Get permission configuration for a section.
     * 
     * @param string $section
     * @return AdminPermission|null
     */
    public function getPermission(string $section): ?AdminPermission
    {
        return Cache::remember("admin_permission_{$section}", 3600, function () use ($section) {
            return AdminPermission::where('section', $section)->first();
        });
    }

    /**
     * Get all permission configurations.
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllPermissions()
    {
        return Cache::remember('admin_permissions_all', 3600, function () {
            return AdminPermission::all();
        });
    }

    /**
     * Update or create permission configuration.
     * 
     * @param string $section
     * @param array $data
     * @param int $superAdminId
     * @return AdminPermission
     */
    public function updatePermission(string $section, array $data, int $superAdminId): AdminPermission
    {
        $permission = AdminPermission::firstOrNew(['section' => $section]);
        
        $permission->fill([
            'section_label' => $data['section_label'] ?? AdminPermission::getAvailableSections()[$section]['label'] ?? $section,
            'allowed_actions' => $data['allowed_actions'] ?? [],
            'allowed_features' => $data['allowed_features'] ?? [],
            'is_enabled' => $data['is_enabled'] ?? true,
            'description' => $data['description'] ?? AdminPermission::getAvailableSections()[$section]['description'] ?? null,
            'updated_by' => $superAdminId,
        ]);

        if (!$permission->exists) {
            $permission->created_by = $superAdminId;
        }

        $permission->save();

        // Clear cache
        Cache::forget("admin_permission_{$section}");
        Cache::forget('admin_permissions_all');

        return $permission;
    }

    /**
     * Initialize default permissions for all sections.
     * 
     * @param int $superAdminId
     * @return void
     */
    public function initializeDefaultPermissions(int $superAdminId): void
    {
        $sections = AdminPermission::getAvailableSections();

        foreach ($sections as $section => $config) {
            AdminPermission::firstOrCreate(
                ['section' => $section],
                [
                    'section_label' => $config['label'],
                    'allowed_actions' => $config['default_actions'],
                    'allowed_features' => $config['default_features'],
                    'is_enabled' => true,
                    'description' => $config['description'],
                    'created_by' => $superAdminId,
                    'updated_by' => $superAdminId,
                ]
            );
        }

        // Clear cache
        Cache::forget('admin_permissions_all');
    }
}
