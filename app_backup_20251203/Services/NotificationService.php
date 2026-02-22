<?php

namespace App\Services;

use App\Models\Broker;
use App\Models\BrokerNotification;
use App\Models\BrokerNotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Notification Service
 * 
 * Handles all broker notifications across multiple channels.
 */
class NotificationService
{
    /**
     * Send notification to broker.
     * 
     * @param int $brokerId Broker ID
     * @param string $type Notification type
     * @param string $title Notification title
     * @param string $message Notification message
     * @param array $data Additional data
     * @param int|null $userId User who triggered the notification
     * @return BrokerNotification
     */
    public function send(int $brokerId, string $type, string $title, string $message, array $data = [], ?int $userId = null): BrokerNotification
    {
        $broker = Broker::findOrFail($brokerId);
        $preferences = $this->getPreferences($brokerId);
        
        // Check if notification type is enabled
        if (!$this->isNotificationEnabled($preferences, $type)) {
            // Still create in-app notification for mandatory types
            if (!$this->isMandatoryType($type)) {
                return null;
            }
        }
        
        // Create in-app notification
        $notification = BrokerNotification::create([
            'broker_id' => $brokerId,
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'channel' => 'in_app',
            'status' => 'pending',
        ]);
        
        // Send via enabled channels
        if ($preferences->in_app_enabled) {
            $notification->update(['status' => 'sent', 'sent_at' => now()]);
        }
        
        // Queue email if enabled
        if ($preferences->email_enabled && $this->shouldSendEmail($preferences, $type)) {
            $this->queueEmail($broker, $notification);
        }
        
        // Queue SMS if enabled
        if ($preferences->sms_enabled && $this->shouldSendSms($preferences, $type)) {
            $this->queueSms($broker, $notification);
        }
        
        return $notification;
    }
    
    /**
     * Send registration successful notification.
     * 
     * @param Broker $broker
     * @return BrokerNotification
     */
    public function sendRegistrationSuccessful(Broker $broker): BrokerNotification
    {
        return $this->send(
            $broker->id,
            'registration_successful',
            'Registration Successful',
            'Your registration has been received. Verification pending. We will notify you once approved.',
            ['broker_id' => $broker->id]
        );
    }
    
    /**
     * Send verification approved notification.
     * 
     * @param Broker $broker
     * @param int $approvedBy User ID
     * @return BrokerNotification
     */
    public function sendVerificationApproved(Broker $broker, int $approvedBy): BrokerNotification
    {
        $loginUrl = route('broker.login');
        
        return $this->send(
            $broker->id,
            'verification_approved',
            'Verification Approved',
            "Congratulations — your broker verification is approved. Login enabled. <a href='{$loginUrl}'>Login here</a>",
            ['broker_id' => $broker->id, 'login_url' => $loginUrl],
            $approvedBy
        );
    }
    
    /**
     * Send verification rejected notification.
     * 
     * @param Broker $broker
     * @param string $reason Rejection reason
     * @param int $rejectedBy User ID
     * @return BrokerNotification
     */
    public function sendVerificationRejected(Broker $broker, string $reason, int $rejectedBy): BrokerNotification
    {
        return $this->send(
            $broker->id,
            'verification_rejected',
            'Verification Rejected',
            "Verification could not be completed. Reason: {$reason}. Please update your documents and reapply.",
            ['broker_id' => $broker->id, 'reason' => $reason],
            $rejectedBy
        );
    }
    
    /**
     * Send new lead notification.
     * 
     * @param Broker $broker
     * @param \App\Models\Customer $lead
     * @return BrokerNotification
     */
    public function sendNewLead(Broker $broker, $lead): BrokerNotification
    {
        $leadUrl = route('leads.show', $lead->id);
        $budget = $lead->client_budget ? '₹' . number_format($lead->client_budget) : 'Not specified';
        
        return $this->send(
            $broker->id,
            'new_lead',
            'New Lead Assigned',
            "New lead assigned: {$lead->client_name} — Budget: {$budget}. <a href='{$leadUrl}'>Open lead</a>",
            ['lead_id' => $lead->id, 'lead_url' => $leadUrl],
            $lead->submitted_by
        );
    }
    
    /**
     * Send direct visit assigned notification.
     * 
     * @param Broker $broker
     * @param \App\Models\Customer $lead
     * @return BrokerNotification
     */
    public function sendDirectVisitAssigned(Broker $broker, $lead): BrokerNotification
    {
        $leadUrl = route('leads.show', $lead->id);
        $dateTime = $lead->visit_date ? $lead->visit_date->format('M d, Y') : 'Date not specified';
        
        return $this->send(
            $broker->id,
            'direct_visit_assigned',
            'Direct Visit Assigned',
            "You have been assigned a direct visit lead for {$lead->client_name} on {$dateTime}. <a href='{$leadUrl}'>View lead</a>",
            ['lead_id' => $lead->id, 'lead_url' => $leadUrl]
        );
    }
    
    /**
     * Send lock-in expires soon notification.
     * 
     * @param Broker $broker
     * @param \App\Models\Customer $lead
     * @param int $daysRemaining
     * @return BrokerNotification
     */
    public function sendLockinExpiresSoon(Broker $broker, $lead, int $daysRemaining): BrokerNotification
    {
        $leadUrl = route('leads.show', $lead->id);
        
        return $this->send(
            $broker->id,
            'lockin_expires_soon',
            'Lock-in Expires Soon',
            "Lead {$lead->client_name} lock-in expires in {$daysRemaining} days. Follow up to retain the lead. <a href='{$leadUrl}'>View lead</a>",
            ['lead_id' => $lead->id, 'days_remaining' => $daysRemaining, 'lead_url' => $leadUrl]
        );
    }
    
    /**
     * Send employee added notification.
     * 
     * @param Broker $broker
     * @param \App\Models\BrokerEmployee $employee
     * @param string $pin
     * @return BrokerNotification
     */
    public function sendEmployeeAdded(Broker $broker, $employee, string $pin): BrokerNotification
    {
        return $this->send(
            $broker->id,
            'employee_added',
            'Employee Added',
            "Employee {$employee->employee_name} has been added to your team. PIN: {$pin}",
            ['employee_id' => $employee->id, 'employee_name' => $employee->employee_name]
        );
    }
    
    /**
     * Send PIN reset notification.
     * 
     * @param Broker $broker
     * @param \App\Models\BrokerEmployee $employee
     * @param string $newPin
     * @return BrokerNotification
     */
    public function sendPinReset(Broker $broker, $employee, string $newPin): BrokerNotification
    {
        return $this->send(
            $broker->id,
            'pin_reset',
            'PIN Reset',
            "PIN has been reset for employee {$employee->employee_name}. New PIN: {$newPin}",
            ['employee_id' => $employee->id, 'employee_name' => $employee->employee_name]
        );
    }
    
    /**
     * Get notification preferences for broker.
     * 
     * @param int $brokerId
     * @return BrokerNotificationPreference
     */
    protected function getPreferences(int $brokerId): BrokerNotificationPreference
    {
        return BrokerNotificationPreference::firstOrCreate(
            ['broker_id' => $brokerId],
            [
                'email_enabled' => true,
                'sms_enabled' => false,
                'in_app_enabled' => true,
                'notify_registration_successful' => true,
                'notify_verification_approved' => true,
                'notify_verification_rejected' => true,
                'notify_new_lead' => true,
                'notify_direct_visit_assigned' => true,
                'notify_lockin_expires_soon' => true,
                'notify_employee_added' => true,
                'notify_pin_reset' => true,
                'language' => 'en',
            ]
        );
    }
    
    /**
     * Check if notification type is enabled.
     * 
     * @param BrokerNotificationPreference $preferences
     * @param string $type
     * @return bool
     */
    protected function isNotificationEnabled(BrokerNotificationPreference $preferences, string $type): bool
    {
        $preferenceMap = [
            'registration_successful' => 'notify_registration_successful',
            'verification_approved' => 'notify_verification_approved',
            'verification_rejected' => 'notify_verification_rejected',
            'new_lead' => 'notify_new_lead',
            'direct_visit_assigned' => 'notify_direct_visit_assigned',
            'lockin_expires_soon' => 'notify_lockin_expires_soon',
            'employee_added' => 'notify_employee_added',
            'pin_reset' => 'notify_pin_reset',
        ];
        
        $preferenceKey = $preferenceMap[$type] ?? null;
        
        return $preferenceKey ? $preferences->$preferenceKey : true;
    }
    
    /**
     * Check if notification type is mandatory (cannot be disabled).
     * 
     * @param string $type
     * @return bool
     */
    protected function isMandatoryType(string $type): bool
    {
        $mandatoryTypes = ['verification_approved', 'verification_rejected'];
        return in_array($type, $mandatoryTypes);
    }
    
    /**
     * Check if email should be sent.
     * 
     * @param BrokerNotificationPreference $preferences
     * @param string $type
     * @return bool
     */
    protected function shouldSendEmail(BrokerNotificationPreference $preferences, string $type): bool
    {
        return $preferences->email_enabled && $this->isNotificationEnabled($preferences, $type);
    }
    
    /**
     * Check if SMS should be sent.
     * 
     * @param BrokerNotificationPreference $preferences
     * @param string $type
     * @return bool
     */
    protected function shouldSendSms(BrokerNotificationPreference $preferences, string $type): bool
    {
        return $preferences->sms_enabled && $this->isNotificationEnabled($preferences, $type);
    }
    
    /**
     * Queue email notification.
     * 
     * @param Broker $broker
     * @param BrokerNotification $notification
     * @return void
     */
    protected function queueEmail(Broker $broker, BrokerNotification $notification): void
    {
        // TODO: Implement email queue
        // For now, log it
        Log::info('Email notification queued', [
            'broker_id' => $broker->id,
            'notification_id' => $notification->id,
            'type' => $notification->type,
        ]);
    }
    
    /**
     * Queue SMS notification.
     * 
     * @param Broker $broker
     * @param BrokerNotification $notification
     * @return void
     */
    protected function queueSms(Broker $broker, BrokerNotification $notification): void
    {
        // TODO: Implement SMS queue
        // For now, log it
        Log::info('SMS notification queued', [
            'broker_id' => $broker->id,
            'notification_id' => $notification->id,
            'type' => $notification->type,
        ]);
    }
    
    /**
     * Get unread notifications for broker.
     * 
     * @param int $brokerId
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUnreadNotifications(int $brokerId, int $limit = 20)
    {
        return BrokerNotification::where('broker_id', $brokerId)
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Mark notification as read.
     * 
     * @param int $notificationId
     * @return void
     */
    public function markAsRead(int $notificationId): void
    {
        $notification = BrokerNotification::findOrFail($notificationId);
        $notification->markAsRead();
    }
    
    /**
     * Mark all notifications as read for broker.
     * 
     * @param int $brokerId
     * @return int Number of notifications marked as read
     */
    public function markAllAsRead(int $brokerId): int
    {
        return BrokerNotification::where('broker_id', $brokerId)
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'status' => 'read']);
    }
}

