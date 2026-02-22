<?php

namespace App\Services;

use App\Models\SupportAccessConfiguration;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Support Access Service
 * 
 * Manages technical support access configuration and validation.
 */
class SupportAccessService
{
    /**
     * Get current support access configuration.
     * 
     * @return SupportAccessConfiguration
     */
    public function getConfiguration(): SupportAccessConfiguration
    {
        $config = SupportAccessConfiguration::first();
        
        if (!$config) {
            $config = SupportAccessConfiguration::create([
                'is_enabled' => false,
                'status' => 'disabled',
            ]);
        }

        // Auto-update status based on dates
        $config->updateStatus();

        return $config->fresh();
    }

    /**
     * Enable support access.
     * 
     * @param array $data
     * @param int $adminId
     * @return SupportAccessConfiguration
     */
    public function enableAccess(array $data, int $adminId): SupportAccessConfiguration
    {
        $config = $this->getConfiguration();

        $config->update([
            'is_enabled' => true,
            'start_date' => $data['start_date'] ?? Carbon::now()->toDateString(),
            'end_date' => $data['end_date'] ?? null,
            'allowed_modules' => $data['allowed_modules'] ?? [],
            'notes' => $data['notes'] ?? null,
            'enabled_by' => $adminId,
            'enabled_at' => now(),
            'disabled_by' => null,
            'disabled_at' => null,
            'status' => $this->calculateStatus($data['start_date'] ?? null, $data['end_date'] ?? null),
        ]);

        // Log activity
        $this->logActivity($adminId, 'support_access_enabled', 'Support access enabled', [
            'start_date' => $config->start_date,
            'end_date' => $config->end_date,
            'allowed_modules' => $config->allowed_modules,
        ]);

        return $config->fresh();
    }

    /**
     * Disable support access.
     * 
     * @param int $adminId
     * @param string|null $reason
     * @return SupportAccessConfiguration
     */
    public function disableAccess(int $adminId, ?string $reason = null): SupportAccessConfiguration
    {
        $config = $this->getConfiguration();

        $config->update([
            'is_enabled' => false,
            'disabled_by' => $adminId,
            'disabled_at' => now(),
            'status' => 'disabled',
            'notes' => $reason ? ($config->notes ? $config->notes . "\n\nDisabled: " . $reason : "Disabled: " . $reason) : $config->notes,
        ]);

        // Log activity
        $this->logActivity($adminId, 'support_access_disabled', 'Support access disabled', [
            'reason' => $reason,
        ]);

        return $config->fresh();
    }

    /**
     * Check if support user can login.
     * 
     * @param User $user
     * @return array ['allowed' => bool, 'message' => string]
     */
    public function canSupportLogin(User $user): array
    {
        // Check if user is a support user
        if ($user->role !== 'support') {
            return [
                'allowed' => false,
                'message' => 'This feature is only for support users.',
            ];
        }

        $config = $this->getConfiguration();

        // Check if support access is enabled
        if (!$config->is_enabled) {
            return [
                'allowed' => false,
                'message' => 'Support access is currently disabled. Please contact administrator.',
            ];
        }

        $now = Carbon::now()->startOfDay();

        // Check if start date has arrived
        if ($config->start_date && $now->lt($config->start_date)) {
            $daysUntilStart = $config->getDaysUntilStart();
            return [
                'allowed' => false,
                'message' => "Support access starts on {$config->start_date->format('F d, Y')}. Please try again then.",
            ];
        }

        // Check if end date has passed
        if ($config->end_date && $now->gt($config->end_date)) {
            return [
                'allowed' => false,
                'message' => "Support access expired on {$config->end_date->format('F d, Y')}. Please contact administrator.",
            ];
        }

        // Check if access is active
        if (!$config->isActive()) {
            return [
                'allowed' => false,
                'message' => 'Support access is not currently active.',
            ];
        }

        return [
            'allowed' => true,
            'message' => 'Access granted.',
            'config' => $config,
        ];
    }

    /**
     * Check if support user can access a specific module.
     * 
     * @param User $user
     * @param string $moduleName
     * @return bool
     */
    public function canAccessModule(User $user, string $moduleName): bool
    {
        if ($user->role !== 'support') {
            return false;
        }

        $config = $this->getConfiguration();

        if (!$config->is_enabled || !$config->isActive()) {
            return false;
        }

        $allowedModules = $config->allowed_modules ?? [];

        // If no modules specified, deny access (security: explicit allow list)
        if (empty($allowedModules)) {
            return false;
        }

        return in_array($moduleName, $allowedModules);
    }

    /**
     * Get allowed modules for support user.
     * 
     * @param User $user
     * @return array
     */
    public function getAllowedModules(User $user): array
    {
        if ($user->role !== 'support') {
            return [];
        }

        $config = $this->getConfiguration();

        if (!$config->is_enabled || !$config->isActive()) {
            return [];
        }

        return $config->allowed_modules ?? [];
    }

    /**
     * Log support activity.
     * 
     * @param int $supportUserId
     * @param string $actionType
     * @param string $moduleName
     * @param string $description
     * @param array|null $oldValues
     * @param array|null $newValues
     * @param string $status
     * @return void
     */
    public function logSupportActivity(
        int $supportUserId,
        string $actionType,
        string $moduleName,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        string $status = 'success'
    ): void {
        \App\Models\SupportActivityLog::create([
            'support_user_id' => $supportUserId,
            'action_type' => $actionType,
            'module_name' => $moduleName,
            'description' => $description,
            'old_values' => $this->maskSensitiveData($oldValues),
            'new_values' => $this->maskSensitiveData($newValues),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'request_url' => request()->fullUrl(),
            'request_method' => request()->method(),
            'status' => $status,
        ]);
    }

    /**
     * Calculate status based on dates.
     * 
     * @param string|null $startDate
     * @param string|null $endDate
     * @return string
     */
    protected function calculateStatus(?string $startDate, ?string $endDate): string
    {
        if (!$startDate && !$endDate) {
            return 'active';
        }

        $now = Carbon::now()->startOfDay();

        if ($startDate && $now->lt($startDate)) {
            return 'active'; // Will be active soon
        }

        if ($endDate && $now->gt($endDate)) {
            return 'expired';
        }

        return 'active';
    }

    /**
     * Mask sensitive data in values.
     * 
     * @param array|null $values
     * @return array|null
     */
    protected function maskSensitiveData(?array $values): ?array
    {
        if (!$values) {
            return null;
        }

        $sensitiveKeys = ['password', 'pin', 'secret', 'api_key', 'token', 'access_key'];

        $masked = $values;

        foreach ($sensitiveKeys as $key) {
            if (isset($masked[$key])) {
                $masked[$key] = '***MASKED***';
            }
        }

        return $masked;
    }

    /**
     * Log activity to main activity log.
     * 
     * @param int $userId
     * @param string $actionType
     * @param string $description
     * @param array|null $metadata
     * @return void
     */
    protected function logActivity(int $userId, string $actionType, string $description, ?array $metadata = null): void
    {
        $activityLogService = app(\App\Services\ActivityLogService::class);
        
        $activityLogService->log(
            $actionType,
            $description,
            'SupportAccessConfiguration',
            null,
            null,
            null,
            $metadata,
            'success',
            null,
            $userId
        );
    }

    /**
     * Auto-disable expired access.
     * 
     * @return int Number of configurations expired
     */
    public function autoDisableExpired(): int
    {
        $configs = SupportAccessConfiguration::where('is_enabled', true)
            ->whereNotNull('end_date')
            ->get();

        $expiredCount = 0;

        foreach ($configs as $config) {
            $config->updateStatus();
            
            if ($config->status === 'expired') {
                $expiredCount++;
                
                // Log expiration
                $this->logActivity(
                    $config->enabled_by ?? 1,
                    'support_access_expired',
                    "Support access expired automatically on {$config->end_date->format('F d, Y')}",
                    [
                        'end_date' => $config->end_date->toDateString(),
                    ]
                );
            }
        }

        return $expiredCount;
    }
}

