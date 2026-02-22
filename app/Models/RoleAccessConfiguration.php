<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Role Access Configuration Model
 * 
 * Manages module access and login status for each role.
 */
class RoleAccessConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'login_enabled',
        'allowed_modules',
        'restricted_modules',
        'notes',
        'configured_by',
        'configured_at',
    ];

    protected $casts = [
        'login_enabled' => 'boolean',
        'allowed_modules' => 'array',
        'restricted_modules' => 'array',
        'configured_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who configured this.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function configuredBy()
    {
        return $this->belongsTo(User::class, 'configured_by');
    }

    /**
     * Get or create configuration for a role.
     * 
     * @param string $role
     * @return RoleAccessConfiguration
     */
    public static function getForRole(string $role): RoleAccessConfiguration
    {
        $config = static::firstOrCreate(
            ['role' => $role],
            [
                'login_enabled' => true,
                'allowed_modules' => static::getDefaultModules($role),
                'restricted_modules' => [],
            ]
        );

        // Ensure dashboard is always in allowed_modules
        $allowedModules = $config->allowed_modules ?? [];
        if (!in_array('dashboard', $allowedModules)) {
            $allowedModules[] = 'dashboard';
            $config->update(['allowed_modules' => $allowedModules]);
        }

        return $config->fresh();
    }

    /**
     * Get default modules for a role.
     * 
     * @param string $role
     * @return array
     */
    protected static function getDefaultModules(string $role): array
    {
        $defaults = [
            'super_admin' => ['dashboard', 'leads', 'visits', 'reports', 'brokers', 'settings', 'role_access_management', 'support_dashboard', 'user_management', 'system_config', 'audit_logs'],
            'admin' => ['dashboard', 'leads', 'visits', 'reports', 'brokers', 'settings', 'role_access_management'],
            'manager' => ['dashboard', 'leads', 'visits', 'reports', 'brokers', 'settings'],
            'crm' => ['dashboard', 'leads', 'visits', 'reports', 'settings'],
            'broker' => ['dashboard', 'leads', 'visits', 'reports'],
            'support' => ['dashboard', 'support_dashboard', 'role_access_management'],
        ];

        return $defaults[$role] ?? ['dashboard']; // Dashboard always enabled by default
    }

    /**
     * Check if a module is accessible for this role.
     * 
     * @param string $moduleName
     * @return bool
     */
    public function canAccessModule(string $moduleName): bool
    {
        // Dashboard is always accessible if login is enabled (special case)
        if ($moduleName === 'dashboard' && $this->login_enabled) {
            return true;
        }

        // If login is disabled, no access
        if (!$this->login_enabled) {
            return false;
        }

        // Check if module is explicitly restricted
        if ($this->restricted_modules && in_array($moduleName, $this->restricted_modules)) {
            return false;
        }

        // If allowed_modules is empty, allow all (backward compatibility)
        if (empty($this->allowed_modules)) {
            return true;
        }

        // Check if module is in allowed list
        return in_array($moduleName, $this->allowed_modules);
    }
}

