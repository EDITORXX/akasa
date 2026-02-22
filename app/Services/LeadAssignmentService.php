<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Models\Broker;
use Illuminate\Support\Facades\DB;

/**
 * Lead Assignment Service
 * 
 * Handles automatic assignment of leads to managers/brokers based on various rules.
 */
class LeadAssignmentService
{
    /**
     * Assign lead automatically based on rules.
     * 
     * @param Customer $customer
     * @param array $options Assignment options
     * @return array ['assigned_to' => User|null, 'mode' => string, 'reason' => string]
     */
    public function assignLead(Customer $customer, array $options = []): array
    {
        // Check lock-in period (use Customer model's isLocked method)
        if ($customer->isLocked() && !($options['force_override'] ?? false)) {
            return [
                'assigned_to' => $customer->assignedManager,
                'mode' => 'locked',
                'reason' => 'Lead is locked-in until ' . $customer->lockin_end->format('Y-m-d'),
            ];
        }
        
        // Broker referral assignment
        if (isset($options['broker_id']) && $options['broker_id']) {
            return $this->assignToBroker($customer, $options['broker_id'], 'broker_referral');
        }
        
        // Form-based assignment (user selected manager)
        if (isset($options['manager_id']) && $options['manager_id']) {
            return $this->assignToManager($customer, $options['manager_id'], 'form');
        }
        
        // Direct visit prefers manager assignment
        if ($customer->is_direct_visit) {
            return $this->assignDirectVisit($customer);
        }
        
        // Auto-assignment based on mode
        $mode = $options['assignment_mode'] ?? 'weighted';
        
        switch ($mode) {
            case 'weighted':
                return $this->assignWeighted($customer);
            case 'random':
                return $this->assignRandom($customer);
            default:
                return $this->assignWeighted($customer);
        }
    }
    
    /**
     * Assign to specific broker.
     * 
     * Assign to specific broker.
     * 
     * @param Customer $customer
     * @param int $brokerId
     * @param string $mode
     * @return array
     */
    protected function assignToBroker(Customer $customer, int $brokerId, string $mode): array
    {
        $broker = Broker::find($brokerId);
        
        if (!$broker || $broker->status !== 'active' || $broker->verification_status !== 'verified') {
            return $this->assignFallback($customer, 'Channel partner not available');
        }
        
        $customer->update([
            'broker_id' => $brokerId,
            'assignment_mode' => $mode,
            'assignment_reason' => 'Assigned to channel partner: ' . $broker->company_name,
        ]);
        
        return [
            'assigned_to' => $broker->user,
            'mode' => $mode,
            'reason' => 'Assigned to referred channel partner',
        ];
    }
    
    /**
     * Assign to specific manager.
     * 
     * @param Customer $customer
     * @param int $managerId
     * @param string $mode
     * @return array
     */
    protected function assignToManager(Customer $customer, int $managerId, string $mode): array
    {
        $manager = User::where('id', $managerId)
            ->where('role', 'manager')
            ->where('is_active', true)
            ->first();
        
        if (!$manager) {
            return $this->assignFallback($customer, 'Manager not available');
        }
        
        // Check daily cap
        if ($this->exceedsDailyCap($manager)) {
            return $this->assignWeighted($customer, 'Manager exceeded daily cap');
        }
        
        $customer->update([
            'assigned_manager_id' => $managerId,
            'assignment_mode' => $mode,
            'assignment_reason' => 'Manually assigned to manager: ' . $manager->username,
            'assigned_at' => now(),
        ]);
        
        return [
            'assigned_to' => $manager,
            'mode' => $mode,
            'reason' => 'Manually assigned',
        ];
    }
    
    /**
     * Assign direct visit lead.
     * 
     * @param Customer $customer
     * @return array
     */
    protected function assignDirectVisit(Customer $customer): array
    {
        $managers = User::where('role', 'manager')
            ->where('is_active', true)
            ->get();
        
        if ($managers->isEmpty()) {
            return $this->assignFallback($customer, 'No managers available');
        }
        
        // Use weighted assignment for direct visits
        return $this->assignWeighted($customer, 'Direct visit assignment');
    }
    
    /**
     * Weighted assignment.
     * 
     * @param Customer $customer
     * @param string $reason
     * @return array
     */
    protected function assignWeighted(Customer $customer, string $reason = 'Weighted assignment'): array
    {
        $managers = User::where('role', 'manager')
            ->where('is_active', true)
            ->get();
        
        if ($managers->isEmpty()) {
            return $this->assignFallback($customer, 'No managers available');
        }
        
        // Filter managers under daily cap
        $eligibleManagers = $managers->filter(function($manager) {
            return !$this->exceedsDailyCap($manager);
        });
        
        if ($eligibleManagers->isEmpty()) {
            // All managers exceeded cap, assign to first available
            $manager = $managers->first();
        } else {
            // Simple weighted: assign based on current load (fewer leads = higher weight)
            $manager = $eligibleManagers->sortBy(function($m) {
                return Customer::where('assigned_manager_id', $m->id)
                    ->whereDate('created_at', today())
                    ->count();
            })->first();
        }
        
        $customer->update([
            'assigned_manager_id' => $manager->id,
            'assignment_mode' => 'weighted',
            'assignment_reason' => $reason,
            'assigned_at' => now(),
        ]);
        
        return [
            'assigned_to' => $manager,
            'mode' => 'weighted',
            'reason' => $reason,
        ];
    }
    
    /**
     * Random assignment.
     * 
     * @param Customer $customer
     * @return array
     */
    protected function assignRandom(Customer $customer): array
    {
        $managers = User::where('role', 'manager')
            ->where('is_active', true)
            ->get();
        
        if ($managers->isEmpty()) {
            return $this->assignFallback($customer, 'No managers available');
        }
        
        $manager = $managers->random();
        
        $customer->update([
            'assigned_manager_id' => $manager->id,
            'assignment_mode' => 'random',
            'assignment_reason' => 'Random assignment',
            'assigned_at' => now(),
        ]);
        
        return [
            'assigned_to' => $manager,
            'mode' => 'random',
            'reason' => 'Random assignment',
        ];
    }
    
    /**
     * Fallback assignment (to admin/CRM pool).
     * 
     * @param Customer $customer
     * @param string $reason
     * @return array
     */
    protected function assignFallback(Customer $customer, string $reason): array
    {
        // Assign to first available admin or CRM
        $fallbackUser = User::whereIn('role', ['admin', 'crm'])
            ->where('is_active', true)
            ->first();
        
        if ($fallbackUser) {
            $customer->update([
                'assigned_manager_id' => $fallbackUser->id,
                'assignment_mode' => 'fallback',
                'assignment_reason' => $reason,
                'assigned_at' => now(),
            ]);
        }
        
        return [
            'assigned_to' => $fallbackUser,
            'mode' => 'fallback',
            'reason' => $reason,
        ];
    }
    
    /**
     * Check if manager exceeds daily cap.
     * 
     * @param User $manager
     * @param int $dailyCap Default 50
     * @return bool
     */
    protected function exceedsDailyCap(User $manager, int $dailyCap = 50): bool
    {
        $todayCount = Customer::where('assigned_manager_id', $manager->id)
            ->whereDate('created_at', today())
            ->count();
        
        return $todayCount >= $dailyCap;
    }
    
    /**
     * Check if lead is locked-in.
     * 
     * @param Customer $customer
     * @return bool
     */
    protected function isLockedIn(Customer $customer): bool
    {
        if (!$customer->lockin_end) {
            return false;
        }
        
        return now()->lt($customer->lockin_end);
    }
}

