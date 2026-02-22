<?php

namespace App\Services;

use App\Models\BrokerEmployee;
use App\Models\User;
use App\Models\Broker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Employee Service
 * 
 * Handles all business logic for broker employees/associates.
 */
class EmployeeService
{
    /**
     * Create a new employee.
     * 
     * @param array $data Employee data
     * @param int $brokerId Broker ID
     * @param int $createdBy User ID who is creating
     * @return array ['employee' => BrokerEmployee, 'pin' => string]
     */
    public function create(array $data, int $brokerId, int $createdBy): array
    {
        DB::beginTransaction();
        
        try {
            // Check for duplicate mobile number
            $existing = BrokerEmployee::where('broker_id', $brokerId)
                ->where('employee_number', $data['employee_number'])
                ->first();
            
            if ($existing) {
                throw new \Exception('Employee with this mobile number already exists under this broker.');
            }
            
            // Generate PIN if not provided
            $pin = $data['pin'] ?? $this->generatePin();
            
            // Create employee
            $employee = BrokerEmployee::create([
                'broker_id' => $brokerId,
                'employee_name' => $data['employee_name'],
                'employee_number' => $data['employee_number'],
                'email' => $data['email'] ?? null,
                'employee_pin' => $pin,
                'status' => 'active',
                'permissions' => $data['permissions'] ?? $this->getDefaultPermissions(),
                'notes' => $data['notes'] ?? null,
            ]);
            
            // Create user account for employee
            $user = $this->createUserAccount($employee, $pin);
            $employee->update(['user_id' => $user->id]);
            
            // Log activity
            $this->logActivity($employee->id, 'created', 'Employee added', $createdBy);
            
            DB::commit();
            
            return [
                'employee' => $employee->fresh(),
                'pin' => $pin,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    /**
     * Update employee.
     * 
     * @param int $id Employee ID
     * @param array $data Updated data
     * @param int $updatedBy User ID
     * @return BrokerEmployee
     */
    public function update(int $id, array $data, int $updatedBy): BrokerEmployee
    {
        $employee = BrokerEmployee::findOrFail($id);
        
        // Check duplicate mobile if changed
        if (isset($data['employee_number']) && $data['employee_number'] !== $employee->employee_number) {
            $existing = BrokerEmployee::where('broker_id', $employee->broker_id)
                ->where('employee_number', $data['employee_number'])
                ->where('id', '!=', $id)
                ->first();
            
            if ($existing) {
                throw new \Exception('Employee with this mobile number already exists.');
            }
        }
        
        $employee->update($data);
        
        $this->logActivity($id, 'updated', 'Employee updated', $updatedBy);
        
        return $employee->fresh();
    }
    
    /**
     * Reset employee PIN.
     * 
     * @param int $id Employee ID
     * @param int $resetBy User ID
     * @param string|null $newPin Optional new PIN, otherwise auto-generated
     * @return array ['employee' => BrokerEmployee, 'pin' => string]
     */
    public function resetPin(int $id, int $resetBy, ?string $newPin = null): array
    {
        $employee = BrokerEmployee::findOrFail($id);
        
        $pin = $newPin ?? $this->generatePin();
        
        $employee->update([
            'employee_pin' => $pin,
            'pin_reset_at' => now(),
            'pin_reset_by' => $resetBy,
            'pin_changed_on_first_login' => false, // Force change on next login
            'failed_login_attempts' => 0, // Reset failed attempts
            'account_locked_until' => null,
        ]);
        
        // Update user account PIN if exists
        if ($employee->user) {
            $employee->user->update(['pin' => $pin]);
        }
        
        $this->logActivity($id, 'pin_reset', 'PIN reset', $resetBy);
        
        return [
            'employee' => $employee->fresh(),
            'pin' => $pin,
        ];
    }
    
    /**
     * Deactivate employee.
     * 
     * @param int $id Employee ID
     * @param int $deactivatedBy User ID
     * @return BrokerEmployee
     */
    public function deactivate(int $id, int $deactivatedBy): BrokerEmployee
    {
        $employee = BrokerEmployee::findOrFail($id);
        
        $employee->update([
            'status' => 'inactive',
        ]);
        
        // Deactivate user account
        if ($employee->user) {
            $employee->user->update(['is_active' => false]);
        }
        
        $this->logActivity($id, 'deactivated', 'Employee deactivated', $deactivatedBy);
        
        return $employee->fresh();
    }
    
    /**
     * Activate employee.
     * 
     * @param int $id Employee ID
     * @param int $activatedBy User ID
     * @return BrokerEmployee
     */
    public function activate(int $id, int $activatedBy): BrokerEmployee
    {
        $employee = BrokerEmployee::findOrFail($id);
        
        $employee->update([
            'status' => 'active',
        ]);
        
        // Activate user account
        if ($employee->user) {
            $employee->user->update(['is_active' => true]);
        }
        
        $this->logActivity($id, 'activated', 'Employee activated', $activatedBy);
        
        return $employee->fresh();
    }
    
    /**
     * Delete employee (soft delete - keep records).
     * 
     * @param int $id Employee ID
     * @param int $deletedBy User ID
     * @return bool
     */
    public function delete(int $id, int $deletedBy): bool
    {
        $employee = BrokerEmployee::findOrFail($id);
        
        // Deactivate instead of delete (for audit)
        $employee->update(['status' => 'inactive']);
        
        // Deactivate user account
        if ($employee->user) {
            $employee->user->update(['is_active' => false]);
        }
        
        $this->logActivity($id, 'deleted', 'Employee deleted (deactivated)', $deletedBy);
        
        return true;
    }
    
    /**
     * Generate secure PIN.
     * 
     * @param int $length PIN length (default 6)
     * @return string
     */
    protected function generatePin(int $length = 6): string
    {
        // Generate cryptographically secure random numeric PIN
        // Using random_int() instead of rand() for better security
        // random_int() is cryptographically secure and suitable for authentication
        return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    }
    
    /**
     * Create user account for employee.
     * 
     * @param BrokerEmployee $employee
     * @param string $pin
     * @return User
     */
    protected function createUserAccount(BrokerEmployee $employee, string $pin): User
    {
        // Check if user already exists
        $existingUser = User::where('phone_number', $employee->employee_number)
            ->where('role', 'broker_employee')
            ->first();
        
        if ($existingUser) {
            // Update existing user
            $existingUser->update([
                'broker_id' => $employee->broker_id,
                'pin' => $pin,
                'is_active' => true,
            ]);
            return $existingUser;
        }
        
        // Create new user
        $user = User::create([
            'username' => $employee->employee_name . '_' . substr($employee->employee_number, -4),
            'phone_number' => $employee->employee_number,
            'pin' => $pin,
            'role' => 'broker_employee',
            'broker_id' => $employee->broker_id,
            'is_active' => true,
        ]);
        
        return $user;
    }
    
    /**
     * Get default permissions for employee.
     * 
     * @return array
     */
    protected function getDefaultPermissions(): array
    {
        return [
            'create_leads' => true,
            'view_own_leads' => true,
            'edit_own_leads' => true,
            'update_status' => true,
            'mark_visit' => true,
        ];
    }
    
    /**
     * Log activity.
     * 
     * @param int $employeeId
     * @param string $action
     * @param string $description
     * @param int $userId
     * @return void
     */
    protected function logActivity(int $employeeId, string $action, string $description, int $userId): void
    {
        $employee = BrokerEmployee::find($employeeId);
        if (!$employee) {
            return;
        }
        
        $log = $employee->activity_log ?? [];
        $log[] = [
            'action' => $action,
            'description' => $description,
            'user_id' => $userId,
            'user_name' => User::find($userId)->username ?? 'Unknown',
            'timestamp' => now()->toIso8601String(),
        ];
        
        // Keep only last 50 entries
        if (count($log) > 50) {
            $log = array_slice($log, -50);
        }
        
        $employee->update(['activity_log' => $log]);
    }
    
    /**
     * Get employees for a broker.
     * 
     * @param int $brokerId
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getEmployees(int $brokerId, array $filters = [])
    {
        $query = BrokerEmployee::where('broker_id', $brokerId)
            ->with(['user', 'customers']);
        
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('employee_name', 'like', "%{$search}%")
                  ->orWhere('employee_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }
}

