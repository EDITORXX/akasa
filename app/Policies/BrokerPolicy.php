<?php

namespace App\Policies;

use App\Models\Broker;
use App\Models\User;

class BrokerPolicy
{
    /**
     * Determine if user can view any brokers.
     */
    public function viewAny(User $user): bool
    {
        // Super Admin, Admin and CRM can view all
        if ($user->isSuperAdmin() || $user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view assigned brokers
        if ($user->isManager()) {
            return true;
        }
        
        // Broker can view only their own
        if ($user->isBroker()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can view the broker.
     */
    public function view(User $user, Broker $broker): bool
    {
        // Super Admin, Admin and CRM can view all
        if ($user->isSuperAdmin() || $user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view only currently assigned brokers
        // Note: Only check assigned_manager_id (current assignment), not pivot table (historical tracking)
        // This matches Broker scopeVisibleTo logic
        if ($user->isManager()) {
            return $broker->assigned_manager_id === $user->id;
        }
        
        // Broker can view only their own
        if ($user->isBroker() && $user->broker_id === $broker->id) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can create brokers.
     */
    public function create(User $user): bool
    {
        // Super Admin and Admin can create brokers
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine if user can update the broker.
     */
    public function update(User $user, Broker $broker): bool
    {
        // Super Admin and Admin can update brokers
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine if user can delete the broker.
     */
    public function delete(User $user, Broker $broker): bool
    {
        // Super Admin and Admin can delete brokers
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine if user can assign manager to broker.
     */
    public function assignManager(User $user, Broker $broker): bool
    {
        // Super Admin and Admin can assign managers
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine if user can verify broker.
     */
    public function verify(User $user, Broker $broker): bool
    {
        // Super Admin and Admin can verify brokers
        return $user->isSuperAdmin() || $user->isAdmin();
    }
}
