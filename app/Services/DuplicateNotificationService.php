<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\LeadLockInAudit;
use App\Services\DuplicateNotificationConfigurationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Duplicate Notification Service
 * 
 * Handles sending duplicate lead notifications based on admin configuration.
 */
class DuplicateNotificationService
{
    protected $configService;

    public function __construct(DuplicateNotificationConfigurationService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Send duplicate lead notification when a duplicate is detected within lock-in period.
     * 
     * @param Customer $duplicateLead The new lead that is a duplicate
     * @param Customer $originalLead The original locked lead
     * @param User|null $duplicateBroker User who submitted the duplicate (broker or associate)
     * @return void
     */
    public function sendDuplicateNotification(Customer $duplicateLead, Customer $originalLead, ?User $duplicateBroker = null): void
    {
        // Check if notifications are enabled
        if (!$this->configService->isEnabled()) {
            return;
        }

        // Get recipients based on configuration
        $recipients = $this->getRecipients();

        if (empty($recipients)) {
            return;
        }

        // Prepare notification data
        $notificationData = $this->prepareNotificationData($duplicateLead, $originalLead, $duplicateBroker);

        // Send notifications to all recipients
        foreach ($recipients as $recipient) {
            try {
                $this->sendToRecipient($recipient, $notificationData, $duplicateLead, $originalLead);
            } catch (\Exception $e) {
                Log::error('Failed to send duplicate notification', [
                    'recipient_id' => $recipient->id,
                    'lead_id' => $duplicateLead->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Log event in lead timeline
        $this->logDuplicateEvent($duplicateLead, $originalLead, $duplicateBroker);
    }

    /**
     * Get all recipients based on configuration.
     * 
     * @return \Illuminate\Support\Collection
     */
    protected function getRecipients()
    {
        $recipientIds = [];

        // Get users by roles
        $roles = $this->configService->getRecipientRoles();
        if (!empty($roles)) {
            $usersByRole = User::whereIn('role', $roles)
                ->where('is_active', true)
                ->pluck('id')
                ->toArray();
            $recipientIds = array_merge($recipientIds, $usersByRole);
        }

        // Get specific users
        $specificUserIds = $this->configService->getRecipientUserIds();
        if (!empty($specificUserIds)) {
            $recipientIds = array_merge($recipientIds, $specificUserIds);
        }

        // Remove duplicates
        $recipientIds = array_unique($recipientIds);

        return User::whereIn('id', $recipientIds)->where('is_active', true)->get();
    }

    /**
     * Prepare notification data.
     * 
     * @param Customer $duplicateLead
     * @param Customer $originalLead
     * @param User|null $duplicateBroker
     * @return array
     */
    protected function prepareNotificationData(Customer $duplicateLead, Customer $originalLead, ?User $duplicateBroker): array
    {
        // Get original broker/owner name
        $originalOwnerName = $this->getOwnerName($originalLead);
        
        // Get duplicate broker/owner name
        $duplicateOwnerName = $this->getBrokerName($duplicateLead, $duplicateBroker);
        
        // Calculate remaining lock-in days
        $remainingDays = $originalLead->getDaysUntilExpiry() ?? 0;

        return [
            'duplicate_lead_id' => $duplicateLead->id,
            'duplicate_lead_name' => $duplicateLead->client_name,
            'original_lead_id' => $originalLead->id,
            'original_lead_name' => $originalLead->client_name,
            'original_owner_name' => $originalOwnerName,
            'duplicate_owner_name' => $duplicateOwnerName,
            'remaining_days' => $remainingDays,
            'visit_date' => $duplicateLead->visit_date?->format('Y-m-d'),
            'project' => $duplicateLead->preferred_locality ?? 'N/A',
        ];
    }

    /**
     * Get owner name for the original lead.
     * 
     * @param Customer $lead
     * @return string
     */
    protected function getOwnerName(Customer $lead): string
    {
        if ($lead->lock_owner_type === 'associate' && $lead->lock_owner_id) {
            $employee = \App\Models\BrokerEmployee::find($lead->lock_owner_id);
            if ($employee) {
                return $employee->employee_name;
            }
        }

        if ($lead->lock_owner_type === 'broker' && $lead->lock_owner_id) {
            $broker = \App\Models\Broker::find($lead->lock_owner_id);
            if ($broker) {
                return $broker->company_name;
            }
        }

        if ($lead->assigned_manager_id) {
            $manager = User::find($lead->assigned_manager_id);
            if ($manager) {
                return $manager->name ?? $manager->username;
            }
        }

        return 'Unknown';
    }

    /**
     * Get broker name for the duplicate lead.
     * 
     * @param Customer $lead
     * @param User|null $user
     * @return string
     */
    protected function getBrokerName(Customer $lead, ?User $user): string
    {
        if ($user) {
            if ($user->broker_id) {
                $broker = \App\Models\Broker::find($user->broker_id);
                if ($broker) {
                    return $broker->company_name;
                }
            }
            return $user->name ?? $user->username;
        }

        if ($lead->employee_id) {
            $employee = \App\Models\BrokerEmployee::find($lead->employee_id);
            if ($employee) {
                return $employee->employee_name;
            }
        }

        if ($lead->broker_id) {
            $broker = \App\Models\Broker::find($lead->broker_id);
            if ($broker) {
                return $broker->company_name;
            }
        }

        return 'Unknown';
    }

    /**
     * Send notification to a recipient.
     * 
     * @param User $recipient
     * @param array $notificationData
     * @param Customer $duplicateLead
     * @param Customer $originalLead
     * @return void
     */
    protected function sendToRecipient(User $recipient, array $notificationData, Customer $duplicateLead, Customer $originalLead): void
    {
        $config = $this->configService->getConfiguration();

        // Send in-app notification
        if ($config->in_app_enabled) {
            $this->sendInAppNotification($recipient, $notificationData, $duplicateLead);
        }

        // Send email notification
        if ($config->email_enabled && $recipient->email) {
            $this->sendEmailNotification($recipient, $notificationData, $duplicateLead, $originalLead);
        }
    }

    /**
     * Send in-app notification.
     * 
     * @param User $recipient
     * @param array $notificationData
     * @param Customer $duplicateLead
     * @return void
     */
    protected function sendInAppNotification(User $recipient, array $notificationData, Customer $duplicateLead): void
    {
        $title = 'Duplicate Lead Detected';
        $message = $this->buildNotificationMessage($notificationData);

        UserNotification::create([
            'user_id' => $recipient->id,
            'type' => 'duplicate_lead_detected',
            'title' => $title,
            'message' => $message,
            'data' => $notificationData,
            'channel' => 'in_app',
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    /**
     * Send email notification.
     * 
     * @param User $recipient
     * @param array $notificationData
     * @param Customer $duplicateLead
     * @param Customer $originalLead
     * @return void
     */
    protected function sendEmailNotification(User $recipient, array $notificationData, Customer $duplicateLead, Customer $originalLead): void
    {
        $subject = "Duplicate Lead Detected - {$notificationData['duplicate_lead_name']} / Lead #{$duplicateLead->id}";
        $viewData = [
            'recipient' => $recipient,
            'notificationData' => $notificationData,
            'duplicateLead' => $duplicateLead,
            'originalLead' => $originalLead,
            'leadUrl' => route('leads.show', $originalLead->id),
        ];

        try {
            Mail::send('emails.duplicate-lead-detected', $viewData, function ($message) use ($recipient, $subject) {
                $message->to($recipient->email, $recipient->name ?? $recipient->username)
                    ->subject($subject);
            });

            // Create notification record
            UserNotification::create([
                'user_id' => $recipient->id,
                'type' => 'duplicate_lead_detected',
                'title' => 'Duplicate Lead Detected',
                'message' => $this->buildNotificationMessage($notificationData),
                'data' => $notificationData,
                'channel' => 'email',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send duplicate lead email notification', [
                'recipient_id' => $recipient->id,
                'error' => $e->getMessage(),
            ]);

            // Create failed notification record
            UserNotification::create([
                'user_id' => $recipient->id,
                'type' => 'duplicate_lead_detected',
                'title' => 'Duplicate Lead Detected',
                'message' => $this->buildNotificationMessage($notificationData),
                'data' => $notificationData,
                'channel' => 'email',
                'status' => 'failed',
                'failure_reason' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Build notification message.
     * 
     * @param array $notificationData
     * @return string
     */
    protected function buildNotificationMessage(array $notificationData): string
    {
        return sprintf(
            "Lead %s (Lead #%d) was already locked under %s. Another broker %s has now submitted a visit form within the lock-in period (%d days remaining).",
            $notificationData['duplicate_lead_name'],
            $notificationData['duplicate_lead_id'],
            $notificationData['original_owner_name'],
            $notificationData['duplicate_owner_name'],
            $notificationData['remaining_days']
        );
    }

    /**
     * Log duplicate event in lead timeline.
     * 
     * @param Customer $duplicateLead
     * @param Customer $originalLead
     * @param User|null $duplicateBroker
     * @return void
     */
    protected function logDuplicateEvent(Customer $duplicateLead, Customer $originalLead, ?User $duplicateBroker): void
    {
        $duplicateBrokerName = $this->getBrokerName($duplicateLead, $duplicateBroker);
        $originalOwnerName = $this->getOwnerName($originalLead);

        LeadLockInAudit::create([
            'customer_id' => $originalLead->id,
            'event_type' => 'duplicate_attempt',
            'actor_id' => $duplicateBroker?->id,
            'actor_type' => $duplicateBroker ? 'user' : 'system',
            'owner_type' => $originalLead->lock_owner_type,
            'owner_id' => $originalLead->lock_owner_id,
            'description' => sprintf(
                'Duplicate Attempt: %s visited while locked to %s (%s)',
                $duplicateBrokerName,
                $originalOwnerName,
                now()->format('d M Y')
            ),
            'metadata' => [
                'duplicate_lead_id' => $duplicateLead->id,
                'duplicate_broker_name' => $duplicateBrokerName,
                'original_owner_name' => $originalOwnerName,
            ],
        ]);
    }
}

