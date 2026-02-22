<?php

namespace App\Policies;

use App\Models\BrokerEmployee;
use App\Models\User;

class BrokerEmployeePolicy
{
    /**
     * Determine if user can view any employees.
     */
    public function viewAny(User $user, ?int $brokerId = null): bool
    {
        // Admin and CRM can view all
        if ($user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view employees of assigned brokers
        if ($user->isManager() && $brokerId) {
            return \App\Models\ManagerBrokerAssignment::where('manager_id', $user->id)
                ->where('broker_id', $brokerId)
                ->exists();
        }
        
        // Broker can view their own employees
        if ($user->isBroker() && $user->broker_id === $brokerId) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can view the employee.
     */
    public function view(User $user, BrokerEmployee $employee): bool
    {
        // Admin and CRM can view all
        if ($user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view employees of assigned brokers
        if ($user->isManager()) {
            return \App\Models\ManagerBrokerAssignment::where('manager_id', $user->id)
                ->where('broker_id', $employee->broker_id)
                ->exists();
        }
        
        // Broker can view their own employees
        if ($user->isBroker() && $user->broker_id === $employee->broker_id) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can create employees.
     */
    public function create(User $user, ?int $brokerId = null): bool
    {
        // Only Admin and Broker (for their own) can create employees
        if ($user->isAdmin()) {
            return true;
        }
        
        if ($user->isBroker() && $user->broker_id === $brokerId) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can update the employee.
     */
    public function update(User $user, BrokerEmployee $employee): bool
    {
        // Only Admin and Broker (for their own employees) can update
        if ($user->isAdmin()) {
            return true;
        }
        
        if ($user->isBroker() && $user->broker_id === $employee->broker_id) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can delete the employee.
     */
    public function delete(User $user, BrokerEmployee $employee): bool
    {
        // Only Admin and Broker (for their own employees) can delete
        if ($user->isAdmin()) {
            return true;
        }
        
        if ($user->isBroker() && $user->broker_id === $employee->broker_id) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can reset employee PIN.
     */
    public function resetPin(User $user, BrokerEmployee $employee): bool
    {
        // Only Admin and Broker (for their own employees) can reset PIN
        if ($user->isAdmin()) {
            return true;
        }
        
        if ($user->isBroker() && $user->broker_id === $employee->broker_id) {
            return true;
        }
        
        return false;
    }
}
