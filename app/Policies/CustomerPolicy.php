<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use App\Models\ManagerBrokerAssignment;

class CustomerPolicy
{
    /**
     * Determine if user can view any customers.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view leads (with filtering)
        return true;
    }

    /**
     * Determine if user can view the customer.
     */
    public function view(User $user, Customer $customer): bool
    {
        // Super Admin, Admin and CRM can view all (matches Customer scopeVisibleTo)
        if ($user->isSuperAdmin() || $user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view leads of assigned brokers OR direct visits assigned to them
        if ($user->isManager()) {
            // Direct visit leads assigned to manager
            if ($customer->assigned_manager_id === $user->id) {
                return true;
            }
            // Leads from assigned brokers
            if ($customer->broker_id) {
                $assignedBrokerIds = ManagerBrokerAssignment::where('manager_id', $user->id)
                    ->pluck('broker_id')
                    ->toArray();
                
                // Also check if broker is directly assigned to manager
                $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                    ->pluck('id')
                    ->toArray();
                
                $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
                
                return in_array($customer->broker_id, $allAssignedBrokerIds);
            }
            return false;
        }
        
        // Broker can view their own leads and their employees' leads
        if ($user->isBroker() && $user->broker_id) {
            if ($customer->broker_id === $user->broker_id) {
                return true;
            }
            // Check if lead belongs to broker's employee
            if ($customer->employee_id) {
                $employee = \App\Models\BrokerEmployee::find($customer->employee_id);
                if ($employee && $employee->broker_id === $user->broker_id) {
                    return true;
                }
            }
            return false;
        }
        
        // Employee can view only their own leads
        if ($user->role === 'employee' || ($user->broker_id && $customer->employee_id)) {
            $employee = \App\Models\BrokerEmployee::where('user_id', $user->id)->first();
            if ($employee && $customer->employee_id === $employee->id) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Determine if user can create customers.
     */
    public function create(User $user): bool
    {
        // Admin, CRM, Broker, and Employee can create leads
        return in_array($user->role, ['admin', 'crm', 'broker', 'employee']);
    }

    /**
     * Determine if user can update the customer.
     */
    public function update(User $user, Customer $customer): bool
    {
        // Admin and CRM can update all
        if ($user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Broker can update their own leads
        if ($user->isBroker() && $user->broker_id === $customer->broker_id) {
            return true;
        }
        
        // Employee can update their own leads
        if ($customer->employee_id) {
            $employee = \App\Models\BrokerEmployee::where('user_id', $user->id)->first();
            if ($employee && $customer->employee_id === $employee->id) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Determine if user can delete the customer.
     */
    public function delete(User $user, Customer $customer): bool
    {
        // Only Admin can delete leads
        return $user->isAdmin();
    }

    /**
     * Determine if user can reassign the customer.
     */
    public function reassign(User $user, Customer $customer): bool
    {
        // Only Admin can reassign leads
        return $user->isAdmin();
    }

    /**
     * Determine if user can view full phone number.
     */
    public function viewFullPhone(User $user, Customer $customer): bool
    {
        // Admin and CRM can always view full phone
        if ($user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Broker can view full phone for their leads
        if ($user->isBroker() && $user->broker_id === $customer->broker_id) {
            return true;
        }
        
        // Employee can view full phone for their leads
        if ($customer->employee_id) {
            $employee = \App\Models\BrokerEmployee::where('user_id', $user->id)->first();
            if ($employee && $customer->employee_id === $employee->id) {
                return true;
            }
        }
        
        // Manager can view full phone for assigned broker leads
        if ($user->isManager() && $customer->broker_id) {
            return ManagerBrokerAssignment::where('manager_id', $user->id)
                ->where('broker_id', $customer->broker_id)
                ->exists();
        }
        
        return false;
    }
}
