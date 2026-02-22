<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

/**
 * Activity Log Service
 * 
 * Comprehensive activity logging service for audit trail.
 */
class ActivityLogService
{
    /**
     * Log an activity.
     * 
     * @param string $actionType Action type (login, logout, create, update, delete, view, etc.)
     * @param string $description Human-readable description
     * @param string|null $entityType Entity type (Customer, Broker, User, etc.)
     * @param int|null $entityId Entity ID
     * @param array|null $oldValues Old values (for updates)
     * @param array|null $newValues New values (for updates)
     * @param array|null $metadata Additional metadata
     * @param string $status success, failed, warning, info
     * @param string|null $errorMessage Error message if failed
     * @param int|null $userId User ID (defaults to authenticated user)
     * @return ActivityLog
     */
    public function log(
        string $actionType,
        string $description,
        ?string $entityType = null,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?array $metadata = null,
        string $status = 'success',
        ?string $errorMessage = null,
        ?int $userId = null
    ): ActivityLog {
        $userId = $userId ?? auth()->id();

        // Get request information
        $ipAddress = Request::ip();
        $userAgent = Request::userAgent();
        $requestUrl = Request::fullUrl();
        $requestMethod = Request::method();

        // Merge request info into metadata
        $fullMetadata = array_merge($metadata ?? [], [
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'request_url' => $requestUrl,
            'request_method' => $requestMethod,
            'timestamp' => now()->toIso8601String(),
        ]);

        try {
            $activityLog = ActivityLog::create([
                'user_id' => $userId,
                'action_type' => $actionType,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'description' => $description,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'metadata' => $fullMetadata,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'request_url' => $requestUrl,
                'request_method' => $requestMethod,
                'status' => $status,
                'error_message' => $errorMessage,
            ]);

            // Also log to Laravel log file
            $this->logToFile($actionType, $description, $userId, $status);

            return $activityLog;
        } catch (\Exception $e) {
            // Log error to file if database logging fails
            Log::error('Failed to create activity log', [
                'action_type' => $actionType,
                'description' => $description,
                'error' => $e->getMessage(),
            ]);
            
            // Still return a log object even if failed
            return new ActivityLog();
        }
    }

    /**
     * Log authentication events.
     * 
     * @param string $action login, logout, failed_login
     * @param int|null $userId
     * @param string|null $errorMessage
     * @return ActivityLog
     */
    public function logAuth(string $action, ?int $userId = null, ?string $errorMessage = null): ActivityLog
    {
        $status = $action === 'failed_login' ? 'failed' : 'success';
        $description = $this->getAuthDescription($action, $userId, $errorMessage);

        return $this->log(
            $action === 'failed_login' ? 'login_attempt_failed' : $action,
            $description,
            'User',
            $userId,
            null,
            null,
            ['error' => $errorMessage],
            $status,
            $errorMessage,
            $userId
        );
    }

    /**
     * Log lead operations.
     * 
     * @param string $action create, update, delete, status_change, assign
     * @param int $leadId
     * @param string $description
     * @param array|null $oldValues
     * @param array|null $newValues
     * @param int|null $userId
     * @return ActivityLog
     */
    public function logLead(
        string $action,
        int $leadId,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ActivityLog {
        return $this->log(
            'lead_' . $action,
            $description,
            'Customer',
            $leadId,
            $oldValues,
            $newValues,
            null,
            'success',
            null,
            $userId
        );
    }

    /**
     * Log broker operations.
     * 
     * @param string $action create, update, delete, verify, reject, assign_manager
     * @param int $brokerId
     * @param string $description
     * @param array|null $oldValues
     * @param array|null $newValues
     * @param int|null $userId
     * @return ActivityLog
     */
    public function logBroker(
        string $action,
        int $brokerId,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ActivityLog {
        return $this->log(
            'broker_' . $action,
            $description,
            'Broker',
            $brokerId,
            $oldValues,
            $newValues,
            null,
            'success',
            null,
            $userId
        );
    }

    /**
     * Log system configuration changes.
     * 
     * @param string $configType lock_in, duplicate_notification, form_config, etc.
     * @param string $description
     * @param array|null $oldValues
     * @param array|null $newValues
     * @param int|null $userId
     * @return ActivityLog
     */
    public function logSystemConfig(
        string $configType,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ActivityLog {
        return $this->log(
            'system_config_update',
            $description,
            'Settings',
            null,
            $oldValues,
            $newValues,
            ['config_type' => $configType],
            'success',
            null,
            $userId
        );
    }

    /**
     * Log duplicate lead detection.
     * 
     * @param int $duplicateLeadId
     * @param int $originalLeadId
     * @param string $description
     * @param int|null $userId
     * @return ActivityLog
     */
    public function logDuplicateDetection(
        int $duplicateLeadId,
        int $originalLeadId,
        string $description,
        ?int $userId = null
    ): ActivityLog {
        return $this->log(
            'duplicate_lead_detected',
            $description,
            'Customer',
            $originalLeadId,
            null,
            null,
            ['duplicate_lead_id' => $duplicateLeadId],
            'info',
            null,
            $userId
        );
    }

    /**
     * Log notification events.
     * 
     * @param string $notificationType
     * @param string $description
     * @param int|null $recipientId
     * @param string $status success, failed
     * @param string|null $errorMessage
     * @param int|null $userId
     * @return ActivityLog
     */
    public function logNotification(
        string $notificationType,
        string $description,
        ?int $recipientId = null,
        string $status = 'success',
        ?string $errorMessage = null,
        ?int $userId = null
    ): ActivityLog {
        return $this->log(
            'notification_sent',
            $description,
            'User',
            $recipientId,
            null,
            null,
            ['notification_type' => $notificationType],
            $status,
            $errorMessage,
            $userId
        );
    }

    /**
     * Get authentication description.
     * 
     * @param string $action
     * @param int|null $userId
     * @param string|null $errorMessage
     * @return string
     */
    protected function getAuthDescription(string $action, ?int $userId, ?string $errorMessage): string
    {
        $user = $userId ? \App\Models\User::find($userId) : null;
        $username = $user ? $user->username : 'Unknown';

        switch ($action) {
            case 'login':
                return "User '{$username}' logged in successfully";
            case 'logout':
                return "User '{$username}' logged out";
            case 'failed_login':
                return "Failed login attempt for user";
            default:
                return "Authentication action: {$action}";
        }
    }

    /**
     * Log to Laravel log file as backup.
     * 
     * @param string $actionType
     * @param string $description
     * @param int|null $userId
     * @param string $status
     * @return void
     */
    protected function logToFile(string $actionType, string $description, ?int $userId, string $status): void
    {
        $logLevel = match($status) {
            'failed' => 'error',
            'warning' => 'warning',
            'info' => 'info',
            default => 'info',
        };

        Log::{$logLevel}($description, [
            'action_type' => $actionType,
            'user_id' => $userId,
            'status' => $status,
        ]);
    }
}

