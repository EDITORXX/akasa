<?php

namespace App\Services;

use App\Models\LeadLockInConfiguration;
use Illuminate\Support\Facades\DB;

/**
 * Lock-In Configuration Service
 * 
 * Manages lock-in settings at global, broker, and associate levels.
 */
class LockInConfigurationService
{
    /**
     * Get or create global configuration.
     * 
     * @return LeadLockInConfiguration
     */
    public function getGlobalConfiguration(): LeadLockInConfiguration
    {
        return LeadLockInConfiguration::firstOrCreate(
            ['level' => 'global'],
            [
                'lock_duration_days' => 30,
                'start_trigger' => 'creation',
                'allow_broker_override' => false, // Brokers cannot override - only admin can set
                'allow_associate_override' => false, // Associates cannot override
                'notification_lead_times' => [7, 3, 1],
                'allowed_override_roles' => ['admin'],
                'merge_behavior' => 'prefer_longer',
                'timezone' => 'UTC',
                'is_active' => true,
            ]
        );
    }

    /**
     * Update global configuration.
     * 
     * @param array $data
     * @return LeadLockInConfiguration
     */
    public function updateGlobalConfiguration(array $data): LeadLockInConfiguration
    {
        $config = $this->getGlobalConfiguration();
        
        $config->update([
            'lock_duration_days' => $data['lock_duration_days'] ?? $config->lock_duration_days,
            'start_trigger' => $data['start_trigger'] ?? $config->start_trigger,
            'allow_broker_override' => $data['allow_broker_override'] ?? $config->allow_broker_override,
            'allow_associate_override' => $data['allow_associate_override'] ?? $config->allow_associate_override,
            'notification_lead_times' => $data['notification_lead_times'] ?? $config->notification_lead_times,
            'allowed_override_roles' => $data['allowed_override_roles'] ?? $config->allowed_override_roles,
            'merge_behavior' => $data['merge_behavior'] ?? $config->merge_behavior,
            'timezone' => $data['timezone'] ?? $config->timezone,
        ]);
        
        return $config->fresh();
    }

    /**
     * Get or create broker configuration.
     * Uses global config as default if broker-specific config doesn't exist.
     * 
     * @param int $brokerId
     * @return LeadLockInConfiguration
     */
    public function getBrokerConfiguration(int $brokerId): LeadLockInConfiguration
    {
        $globalConfig = $this->getGlobalConfiguration();
        
        return LeadLockInConfiguration::firstOrCreate(
            [
                'level' => 'broker',
                'broker_id' => $brokerId,
            ],
            [
                'lock_duration_days' => $globalConfig->lock_duration_days,
                'start_trigger' => $globalConfig->start_trigger,
                'is_active' => true,
            ]
        );
    }

    /**
     * Update broker configuration.
     * Only admin can update broker configurations.
     * 
     * @param int $brokerId
     * @param array $data
     * @return LeadLockInConfiguration
     */
    public function updateBrokerConfiguration(int $brokerId, array $data): LeadLockInConfiguration
    {
        $config = $this->getBrokerConfiguration($brokerId);
        
        // Get global config to use as default if broker config doesn't exist
        $globalConfig = $this->getGlobalConfiguration();
        
        $config->update([
            'lock_duration_days' => $data['lock_duration_days'] ?? $globalConfig->lock_duration_days,
            'start_trigger' => $data['start_trigger'] ?? $globalConfig->start_trigger,
            'is_active' => $data['is_active'] ?? $config->is_active,
        ]);
        
        return $config->fresh();
    }

    /**
     * Get all broker configurations.
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllBrokerConfigurations()
    {
        return LeadLockInConfiguration::where('level', 'broker')
            ->with('broker')
            ->get();
    }

    /**
     * Get or create associate configuration.
     * 
     * @param int $associateId
     * @return LeadLockInConfiguration
     */
    public function getAssociateConfiguration(int $associateId): LeadLockInConfiguration
    {
        return LeadLockInConfiguration::firstOrCreate(
            [
                'level' => 'associate',
                'associate_id' => $associateId,
            ],
            [
                'lock_duration_days' => 30,
                'start_trigger' => 'creation',
                'is_active' => true,
            ]
        );
    }

    /**
     * Update associate configuration.
     * 
     * @param int $associateId
     * @param array $data
     * @return LeadLockInConfiguration
     */
    public function updateAssociateConfiguration(int $associateId, array $data): LeadLockInConfiguration
    {
        $config = $this->getAssociateConfiguration($associateId);
        
        $config->update([
            'lock_duration_days' => $data['lock_duration_days'] ?? $config->lock_duration_days,
            'start_trigger' => $data['start_trigger'] ?? $config->start_trigger,
        ]);
        
        return $config->fresh();
    }

    /**
     * Get effective lock-in period for a lead.
     * Priority: Broker-specific config > Global config
     * 
     * @param \App\Models\Customer $lead
     * @return array ['lock_duration_days' => int, 'config_type' => string, 'config_source' => string]
     */
    public function getEffectiveLockInPeriodForLead($lead): array
    {
        $globalConfig = $this->getGlobalConfiguration();
        
        // Check if lead has a broker
        if ($lead->broker_id) {
            // Check for broker-specific configuration
            $brokerConfig = LeadLockInConfiguration::where('level', 'broker')
                ->where('broker_id', $lead->broker_id)
                ->where('is_active', true)
                ->with('broker')
                ->first();
            
            if ($brokerConfig) {
                return [
                    'lock_duration_days' => $brokerConfig->lock_duration_days,
                    'config_type' => 'broker',
                    'config_source' => $brokerConfig->broker ? $brokerConfig->broker->company_name : ('Channel Partner #' . $lead->broker_id),
                    'start_trigger' => $brokerConfig->start_trigger,
                ];
            }
        }
        
        // Use global configuration
        return [
            'lock_duration_days' => $globalConfig->lock_duration_days,
            'config_type' => 'global',
            'config_source' => 'Global Configuration',
            'start_trigger' => $globalConfig->start_trigger,
        ];
    }
}

