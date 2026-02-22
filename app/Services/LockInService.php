<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LeadLockInConfiguration;
use App\Models\LeadLockInAudit;
use App\Models\User;
use App\Models\Broker;
use App\Models\BrokerEmployee;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Lock-In Service
 * 
 * Handles all lock-in logic: creation, expiry, force unlock, notifications.
 */
class LockInService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Create or update lock for a lead.
     * 
     * @param Customer $customer
     * @param array $options Optional overrides
     * @return Customer
     */
    public function createLock(Customer $customer, array $options = []): Customer
    {
        DB::beginTransaction();
        
        try {
            // Determine owner
            $owner = $this->determineOwner($customer, $options);
            
            // Get effective configuration
            $config = $this->getEffectiveConfiguration($owner);
            
            // Skip if duration is zero
            if ($config['lock_duration_days'] <= 0) {
                DB::commit();
                return $customer;
            }
            
            // Determine start trigger
            $startTime = $this->getStartTime($customer, $config['start_trigger'], $options);
            
            // Calculate expiry
            $expiry = $startTime->copy()->addDays($config['lock_duration_days']);
            
            // Update customer with lock information
            $customer->update([
                'lockin_start' => $startTime,
                'lockin_end' => $expiry,
                'lock_owner_type' => $owner['type'],
                'lock_owner_id' => $owner['id'],
                'lock_source' => $config['lock_source'],
                'lock_effective_days' => $config['lock_duration_days'],
                'lock_state' => 'locked',
                'is_expired' => false,
                'is_force_unlocked' => false,
            ]);
            
            // Create audit entry
            $this->createAuditEntry($customer, 'lock_created', [
                'owner_type' => $owner['type'],
                'owner_id' => $owner['id'],
                'effective_days' => $config['lock_duration_days'],
                'lock_start' => $startTime,
                'lock_expiry' => $expiry,
                'lock_source' => $config['lock_source'],
                'description' => "Lock created for {$owner['name']}. Duration: {$config['lock_duration_days']} days. Expires: {$expiry->format('Y-m-d H:i')}",
            ]);
            
            // Send notification
            $this->sendLockCreatedNotification($customer, $owner, $expiry);
            
            DB::commit();
            
            return $customer->fresh();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Determine lock owner.
     * 
     * @param Customer $customer
     * @param array $options
     * @return array ['type' => string, 'id' => int|null, 'name' => string]
     */
    protected function determineOwner(Customer $customer, array $options = []): array
    {
        // Priority: Associate > Broker > System/Manager
        
        // Check if associate is explicitly set or created the lead
        if (isset($options['owner_type']) && $options['owner_type'] === 'associate') {
            $associate = BrokerEmployee::find($options['owner_id'] ?? $customer->employee_id);
            if ($associate) {
                return [
                    'type' => 'associate',
                    'id' => $associate->id,
                    'name' => $associate->employee_name,
                ];
            }
        }
        
        if ($customer->employee_id) {
            $associate = BrokerEmployee::find($customer->employee_id);
            if ($associate) {
                return [
                    'type' => 'associate',
                    'id' => $associate->id,
                    'name' => $associate->employee_name,
                ];
            }
        }
        
        // Check broker
        if (isset($options['owner_type']) && $options['owner_type'] === 'broker') {
            $broker = Broker::find($options['owner_id'] ?? $customer->broker_id);
            if ($broker) {
                return [
                    'type' => 'broker',
                    'id' => $broker->id,
                    'name' => $broker->company_name,
                ];
            }
        }
        
        if ($customer->broker_id) {
            $broker = Broker::find($customer->broker_id);
            if ($broker) {
                return [
                    'type' => 'broker',
                    'id' => $broker->id,
                    'name' => $broker->company_name,
                ];
            }
        }
        
        // Default to system/manager
        if ($customer->assigned_manager_id) {
            $manager = User::find($customer->assigned_manager_id);
            if ($manager) {
                return [
                    'type' => 'manager',
                    'id' => $manager->id,
                    'name' => $manager->username,
                ];
            }
        }
        
        return [
            'type' => 'system',
            'id' => null,
            'name' => 'System',
        ];
    }

    /**
     * Get effective lock-in configuration.
     * 
     * @param array $owner
     * @return array
     */
    protected function getEffectiveConfiguration(array $owner): array
    {
        $globalConfig = LeadLockInConfiguration::where('level', 'global')
            ->where('is_active', true)
            ->first();
        
        // Check associate-level config
        if ($owner['type'] === 'associate' && $owner['id']) {
            $associateConfig = LeadLockInConfiguration::where('level', 'associate')
                ->where('associate_id', $owner['id'])
                ->where('is_active', true)
                ->first();
            
            if ($associateConfig) {
                return [
                    'lock_duration_days' => $associateConfig->lock_duration_days,
                    'start_trigger' => $associateConfig->start_trigger,
                    'lock_source' => 'associate_policy',
                ];
            }
        }
        
        // Check broker-level config
        if ($owner['type'] === 'broker' && $owner['id']) {
            $brokerConfig = LeadLockInConfiguration::where('level', 'broker')
                ->where('broker_id', $owner['id'])
                ->where('is_active', true)
                ->first();
            
            if ($brokerConfig) {
                // Check if broker override is allowed
                if ($globalConfig && $globalConfig->allow_broker_override) {
                    return [
                        'lock_duration_days' => $brokerConfig->lock_duration_days,
                        'start_trigger' => $brokerConfig->start_trigger,
                        'lock_source' => 'broker_default',
                    ];
                }
            }
        }
        
        // Use global default
        if ($globalConfig) {
            return [
                'lock_duration_days' => $globalConfig->lock_duration_days,
                'start_trigger' => $globalConfig->start_trigger,
                'lock_source' => 'global_default',
            ];
        }
        
        // Fallback defaults
        return [
            'lock_duration_days' => 30,
            'start_trigger' => 'creation',
            'lock_source' => 'global_default',
        ];
    }

    /**
     * Get lock start time based on trigger.
     * 
     * @param Customer $customer
     * @param string $trigger
     * @param array $options
     * @return Carbon
     */
    protected function getStartTime(Customer $customer, string $trigger, array $options = []): Carbon
    {
        if (isset($options['start_time'])) {
            return Carbon::parse($options['start_time']);
        }
        
        switch ($trigger) {
            case 'first_contact':
                // Use first contact date if available, otherwise creation
                return $customer->created_at;
                
            case 'booking':
                // Use booking date if available, otherwise creation
                if ($customer->status === 'booking' || $customer->status === 'won') {
                    return $customer->updated_at;
                }
                return $customer->created_at;
                
            case 'creation':
            default:
                return $customer->created_at;
        }
    }

    /**
     * Force unlock a lead.
     * 
     * @param Customer $customer
     * @param User $actor
     * @param string $justification
     * @return Customer
     */
    public function forceUnlock(Customer $customer, User $actor, string $justification): Customer
    {
        // Check if actor has permission
        $config = $this->getGlobalConfiguration();
        $allowedRoles = $config['allowed_override_roles'] ?? ['admin'];
        
        if (!in_array($actor->role, $allowedRoles)) {
            throw new \Exception('You do not have permission to force unlock leads.');
        }
        
        // Check for concurrent unlock attempts
        if ($customer->is_force_unlocked) {
            throw new \Exception('This lead has already been force unlocked.');
        }
        
        DB::beginTransaction();
        
        try {
            $originalOwner = [
                'type' => $customer->lock_owner_type,
                'id' => $customer->lock_owner_id,
            ];
            
            // Update customer
            $customer->update([
                'is_force_unlocked' => true,
                'force_unlocked_by' => $actor->id,
                'force_unlocked_at' => now(),
                'force_unlock_justification' => $justification,
                'lock_state' => 'unlocked',
            ]);
            
            // Create audit entry
            $this->createAuditEntry($customer, 'force_unlocked', [
                'actor_id' => $actor->id,
                'actor_type' => 'user',
                'justification' => $justification,
                'original_owner_type' => $originalOwner['type'],
                'original_owner_id' => $originalOwner['id'],
                'description' => "Lock force unlocked by {$actor->username}. Reason: {$justification}",
            ], $actor->id);
            
            // Send notification to original owner
            $this->sendForceUnlockNotification($customer, $originalOwner, $actor, $justification);
            
            DB::commit();
            
            return $customer->fresh();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Check and process expiring locks.
     * 
     * @return array ['processed' => int, 'expired' => int, 'reminders_sent' => int]
     */
    public function processExpiringLocks(): array
    {
        $results = [
            'processed' => 0,
            'expired' => 0,
            'reminders_sent' => 0,
        ];
        
        // Get all locked leads
        $lockedLeads = Customer::where('lock_state', 'locked')
            ->whereNotNull('lockin_end')
            ->where('is_force_unlocked', false)
            ->get();
        
        foreach ($lockedLeads as $lead) {
            $results['processed']++;
            
            // Check if expired
            if (now()->gte($lead->lockin_end)) {
                $this->expireLock($lead);
                $results['expired']++;
            } else {
                // Check if expiring soon and send reminders
                $remindersSent = $this->checkAndSendExpiryReminders($lead);
                $results['reminders_sent'] += $remindersSent;
            }
        }
        
        return $results;
    }

    /**
     * Expire a lock.
     * 
     * @param Customer $customer
     * @return void
     */
    protected function expireLock(Customer $customer): void
    {
        DB::beginTransaction();
        
        try {
            $customer->update([
                'lock_state' => 'expired',
                'is_expired' => true,
            ]);
            
            // Create audit entry
            $this->createAuditEntry($customer, 'lock_expired', [
                'lock_expiry' => $customer->lockin_end,
                'description' => "Lock expired on {$customer->lockin_end->format('Y-m-d H:i')}",
            ]);
            
            // Send expiry notification
            $this->sendLockExpiredNotification($customer);
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Check and send expiry reminders.
     * 
     * @param Customer $customer
     * @return int Number of reminders sent
     */
    protected function checkAndSendExpiryReminders(Customer $customer): int
    {
        $config = $this->getGlobalConfiguration();
        $leadTimes = $config['notification_lead_times'] ?? [7, 3, 1];
        
        $daysUntilExpiry = $customer->getDaysUntilExpiry();
        if ($daysUntilExpiry === null) {
            return 0;
        }
        
        $remindersSent = 0;
        
        foreach ($leadTimes as $days) {
            // Check if we should send reminder for this day
            if ($daysUntilExpiry == $days) {
                // Check if reminder already sent for this day
                $alreadySent = LeadLockInAudit::where('customer_id', $customer->id)
                    ->where('event_type', 'lock_notification_sent')
                    ->where('metadata->days_remaining', $days)
                    ->whereDate('created_at', today())
                    ->exists();
                
                if (!$alreadySent) {
                    $this->sendExpiringSoonNotification($customer, $days);
                    $remindersSent++;
                }
            }
        }
        
        // Update lock state if expiring soon
        if ($daysUntilExpiry <= 3 && $customer->lock_state !== 'expiring_soon') {
            $customer->update(['lock_state' => 'expiring_soon']);
        }
        
        return $remindersSent;
    }

    /**
     * Create audit entry.
     * 
     * @param Customer $customer
     * @param string $eventType
     * @param array $data
     * @param int|null $actorId
     * @return LeadLockInAudit
     */
    protected function createAuditEntry(Customer $customer, string $eventType, array $data, ?int $actorId = null): LeadLockInAudit
    {
        return LeadLockInAudit::create([
            'customer_id' => $customer->id,
            'event_type' => $eventType,
            'actor_id' => $actorId ?? auth()->id(),
            'actor_type' => $actorId ? 'user' : 'system',
            'owner_type' => $data['owner_type'] ?? $customer->lock_owner_type,
            'owner_id' => $data['owner_id'] ?? $customer->lock_owner_id,
            'effective_days' => $data['effective_days'] ?? $customer->lock_effective_days,
            'lock_start' => $data['lock_start'] ?? $customer->lockin_start,
            'lock_expiry' => $data['lock_expiry'] ?? $customer->lockin_end,
            'lock_source' => $data['lock_source'] ?? $customer->lock_source,
            'justification' => $data['justification'] ?? null,
            'description' => $data['description'] ?? null,
            'metadata' => $data,
        ]);
    }

    /**
     * Get global configuration.
     * 
     * @return array
     */
    protected function getGlobalConfiguration(): array
    {
        $config = LeadLockInConfiguration::where('level', 'global')
            ->where('is_active', true)
            ->first();
        
        if ($config) {
            return [
                'lock_duration_days' => $config->lock_duration_days,
                'start_trigger' => $config->start_trigger,
                'notification_lead_times' => $config->notification_lead_times ?? [7, 3, 1],
                'allowed_override_roles' => $config->allowed_override_roles ?? ['admin'],
                'merge_behavior' => $config->merge_behavior ?? 'prefer_longer',
                'timezone' => $config->timezone ?? 'UTC',
            ];
        }
        
        // Defaults
        return [
            'lock_duration_days' => 30,
            'start_trigger' => 'creation',
            'notification_lead_times' => [7, 3, 1],
            'allowed_override_roles' => ['admin'],
            'merge_behavior' => 'prefer_longer',
            'timezone' => 'UTC',
        ];
    }

    /**
     * Send lock created notification.
     * 
     * @param Customer $customer
     * @param array $owner
     * @param Carbon $expiry
     * @return void
     */
    protected function sendLockCreatedNotification(Customer $customer, array $owner, Carbon $expiry): void
    {
        // TODO: Implement notification sending
        // This will be integrated with NotificationService
    }

    /**
     * Send expiring soon notification.
     * 
     * @param Customer $customer
     * @param int $daysRemaining
     * @return void
     */
    protected function sendExpiringSoonNotification(Customer $customer, int $daysRemaining): void
    {
        // Create audit entry
        $this->createAuditEntry($customer, 'lock_notification_sent', [
            'description' => "Expiry reminder sent. {$daysRemaining} days remaining.",
            'days_remaining' => $daysRemaining,
        ]);
        
        // TODO: Send actual notification via NotificationService
        // This will notify owner, manager, and admin
    }

    /**
     * Send lock expired notification.
     * 
     * @param Customer $customer
     * @return void
     */
    protected function sendLockExpiredNotification(Customer $customer): void
    {
        // Get assigned manager
        $manager = $customer->assignedManager;
        
        if ($manager) {
            $leadUrl = route('leads.show', $customer->id);
            $message = "Lead <strong>{$customer->client_name}</strong> lock-in period has expired. <a href='{$leadUrl}'>View lead</a>";
            
            // Create notification for manager
            \App\Models\UserNotification::create([
                'user_id' => $manager->id,
                'type' => 'lead_expired',
                'title' => 'Lead Lock-In Expired',
                'message' => $message,
                'data' => [
                    'lead_id' => $customer->id,
                    'lead_name' => $customer->client_name,
                    'lead_url' => $leadUrl,
                    'lockin_end' => $customer->lockin_end?->format('Y-m-d H:i'),
                ],
                'channel' => 'in_app',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }
    }

    /**
     * Send force unlock notification.
     * 
     * @param Customer $customer
     * @param array $originalOwner
     * @param User $actor
     * @param string $justification
     * @return void
     */
    protected function sendForceUnlockNotification(Customer $customer, array $originalOwner, User $actor, string $justification): void
    {
        // TODO: Implement notification sending to original owner
    }

    /**
     * Check if user can reassign lead.
     * 
     * @param Customer $customer
     * @param User $user
     * @return array ['allowed' => bool, 'reason' => string|null]
     */
    public function canReassign(Customer $customer, User $user): array
    {
        // If not locked, allow
        if (!$customer->isLocked()) {
            return ['allowed' => true, 'reason' => null];
        }
        
        // Check if user is owner
        if ($customer->lock_owner_type === 'associate' && $customer->lock_owner_id) {
            $employee = BrokerEmployee::find($customer->lock_owner_id);
            if ($employee && $employee->user_id === $user->id) {
                return ['allowed' => true, 'reason' => null];
            }
        }
        
        if ($customer->lock_owner_type === 'broker' && $customer->lock_owner_id) {
            $broker = Broker::find($customer->lock_owner_id);
            if ($broker && $broker->user_id === $user->id) {
                return ['allowed' => true, 'reason' => null];
            }
        }
        
        // Check if user has override permission
        $config = $this->getGlobalConfiguration();
        $allowedRoles = $config['allowed_override_roles'] ?? ['admin'];
        
        if (in_array($user->role, $allowedRoles)) {
            return [
                'allowed' => false,
                'reason' => 'locked',
                'requires_override' => true,
            ];
        }
        
        return [
            'allowed' => false,
            'reason' => "This lead is locked until {$customer->lockin_end->format('Y-m-d H:i')} by {$this->getOwnerName($customer)}. Contact admin to request an override.",
        ];
    }

    /**
     * Get owner name for display.
     * 
     * @param Customer $customer
     * @return string
     */
    protected function getOwnerName(Customer $customer): string
    {
        if ($customer->lock_owner_type === 'associate' && $customer->lock_owner_id) {
            $employee = BrokerEmployee::find($customer->lock_owner_id);
            return $employee ? $employee->employee_name : 'Associate';
        }
        
        if ($customer->lock_owner_type === 'broker' && $customer->lock_owner_id) {
            $broker = Broker::find($customer->lock_owner_id);
            return $broker ? $broker->company_name : 'Channel Partner';
        }
        
        return ucfirst($customer->lock_owner_type ?? 'System');
    }
}

