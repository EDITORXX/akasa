<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Helpers\PhoneHelper;
use Illuminate\Support\Facades\DB;

/**
 * Phone Masking Service
 * 
 * Handles phone number masking based on user roles and permissions.
 * Logs phone view events for audit trail.
 */
class PhoneMaskingService
{
    /**
     * Get masked phone number for display.
     * 
     * @param Customer $customer
     * @param User|null $viewer
     * @return string Masked or full phone number
     */
    public function getMaskedPhone(Customer $customer, ?User $viewer = null): string
    {
        if (!$viewer) {
            $viewer = auth()->user();
        }
        
        if (!$viewer) {
            return $this->maskPhone($customer->client_contact_number);
        }
        
        // Check if viewer can see full number
        if ($this->canViewFullPhone($customer, $viewer)) {
            // Log phone view
            $this->logPhoneView($customer->id, $viewer->id);
            return $customer->client_contact_number;
        }
        
        return $this->maskPhone($customer->client_contact_number);
    }
    
    /**
     * Check if user can view full phone number.
     * 
     * @param Customer $customer
     * @param User $viewer
     * @return bool
     */
    protected function canViewFullPhone(Customer $customer, User $viewer): bool
    {
        // Admin can always see full number
        if ($viewer->isAdmin()) {
            return true;
        }
        
        // Check if phone masking is enabled
        $maskingEnabled = \App\Models\GeneralSetting::isPhoneMaskingEnabled();
        
        // If masking is enabled, Manager and CRM cannot see full numbers
        if ($maskingEnabled) {
            if ($viewer->isManager() || $viewer->isCrm()) {
                return false;
            }
        }
        
        // CRM can see full number (if masking is disabled)
        if ($viewer->isCrm() && !$maskingEnabled) {
            return true;
        }
        
        // Manager can see full number only if masking is disabled and broker is assigned
        if ($viewer->isManager() && !$maskingEnabled) {
            if ($customer->broker_id) {
                $assignedBrokerIds = \App\Models\ManagerBrokerAssignment::where('manager_id', $viewer->id)
                    ->pluck('broker_id')
                    ->toArray();
                $directAssigned = \App\Models\Broker::where('assigned_manager_id', $viewer->id)
                    ->pluck('id')
                    ->toArray();
                $allAssigned = array_unique(array_merge($assignedBrokerIds, $directAssigned));
                
                return in_array($customer->broker_id, $allAssigned);
            }
        }
        
        // Assigned broker can see full number
        if ($customer->broker_id && $viewer->broker_id === $customer->broker_id) {
            return true;
        }
        
        // Assigned employee can see full number
        if ($customer->employee_id && $viewer->id === $customer->employee_id) {
            return true;
        }
        
        // Assigned manager can see full number (if masking is disabled)
        if ($customer->assigned_manager_id === $viewer->id && !$maskingEnabled) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Mask phone number.
     * Format: First 2 digits + xxxxx + Last 3 digits
     * Example: 9876543210 -> 98xxxxx210
     * 
     * @param string $phone
     * @return string Masked phone
     */
    protected function maskPhone(string $phone): string
    {
        return PhoneHelper::mask($phone, false);
    }
    
    /**
     * Log phone view event.
     * 
     * @param int $customerId
     * @param int $userId
     * @return void
     */
    protected function logPhoneView(int $customerId, int $userId): void
    {
        $customer = Customer::find($customerId);
        if (!$customer) {
            return;
        }
        
        $log = $customer->phone_view_log ?? [];
        $log[] = [
            'user_id' => $userId,
            'user_name' => auth()->user()->username ?? 'Unknown',
            'viewed_at' => now()->toIso8601String(),
        ];
        
        // Keep only last 50 entries
        if (count($log) > 50) {
            $log = array_slice($log, -50);
        }
        
        $customer->update(['phone_view_log' => $log]);
    }
}

