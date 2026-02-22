<?php

namespace App\Services;

use App\Models\Broker;
use App\Models\User;
use App\Services\NotificationService;
use App\Events\BrokerRegistered;
use App\Events\BrokerVerified;
use App\Events\BrokerRejected;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Broker Service
 * 
 * Handles all business logic related to brokers/associates.
 * This service contains logic for:
 * - Creating brokers (admin and public)
 * - Updating brokers
 * - Verifying brokers
 * - Managing broker-user relationships
 * - Manager assignments
 * - Status controls
 */
class BrokerService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Create a new broker (Admin registration with direct verification option).
     * 
     * @param array $data Broker data
     * @param int|null $createdBy User ID who is creating (admin)
     * @param bool $autoVerify Auto verify if created by admin
     * @return Broker
     */
    public function create(array $data, ?int $createdBy = null, bool $autoVerify = false)
    {
        DB::beginTransaction();
        
        try {
            $verificationStatus = $autoVerify ? 'verified' : 'pending';
            
            $broker = Broker::create([
                'registration_type' => $data['registration_type'],
                'company_name' => $data['company_name'],
                'owner_name' => $data['owner_name'] ?? null,
                'address' => $data['address'],
                'contact_number' => $data['contact_number'],
                'alternate_number' => $data['alternate_number'] ?? null,
                'account_details' => $data['account_details'] ?? null,
                'gst' => $data['gst'] ?? null,
                'email' => $data['email'] ?? null,
                'rera_reg_no' => $data['rera_reg_no'] ?? null,
                'documents_path' => $data['documents_path'] ?? null,
                'verification_status' => $verificationStatus,
                'status' => $data['status'] ?? 'active',
                'verified_by' => $autoVerify ? $createdBy : null,
                'verified_at' => $autoVerify ? now() : null,
            ]);
            
            // If auto-verified, create user account immediately
            if ($autoVerify) {
                $user = $this->createBrokerUser($broker, $data);
                $broker->update(['user_id' => $user->id]);
            }
            
            DB::commit();
            
            // Fire broker registered event
            event(new BrokerRegistered($broker));
            
            return $broker;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update an existing broker.
     * 
     * @param int $id Broker ID
     * @param array $data Updated data
     * @return Broker
     */
    public function update(int $id, array $data)
    {
        $broker = Broker::findOrFail($id);
        
        $broker->update($data);
        
        return $broker->fresh();
    }

    /**
     * Delete a broker.
     * 
     * @param int $id Broker ID
     * @return bool
     */
    public function delete(int $id)
    {
        DB::beginTransaction();

        try {
            $broker = Broker::findOrFail($id);

            if ($broker->user) {
                $broker->user->update(['is_active' => false]);
                $broker->user->delete();
            }

            $deleted = $broker->delete();

            DB::commit();

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Verify a broker (admin only).
     * 
     * @param int $id Broker ID
     * @param int $verifiedBy User ID who is verifying
     * @return Broker
     */
    public function verify(int $id, int $verifiedBy)
    {
        DB::beginTransaction();
        
        try {
            $broker = Broker::findOrFail($id);
            
            $broker->update([
                'verification_status' => 'verified',
                'verified_by' => $verifiedBy,
                'verified_at' => now(),
            ]);
            
            // Create user account for broker if not exists
            if (!$broker->user_id) {
                $user = $this->createBrokerUser($broker);
                $broker->update(['user_id' => $user->id]);
            } else {
                // Activate user account if exists
                if ($broker->user) {
                    $broker->user->update(['is_active' => true]);
                }
            }
            
            DB::commit();
            
            // Fire broker verified event
            event(new BrokerVerified($broker->fresh()));
            
            // Send notification
            $this->notificationService->sendVerificationApproved($broker->fresh(), $verifiedBy);
            
            return $broker->fresh();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reject a broker (admin only).
     * 
     * @param int $id Broker ID
     * @param int $rejectedBy User ID who is rejecting
     * @return Broker
     */
    public function reject(int $id, int $rejectedBy, string $reason = '')
    {
        $broker = Broker::findOrFail($id);
        
        $broker->update([
            'verification_status' => 'rejected',
            'verified_by' => $rejectedBy,
            'verified_at' => now(),
        ]);
        
        // Deactivate user account if exists
        if ($broker->user) {
            $broker->user->update(['is_active' => false]);
        }
        
        // Fire broker rejected event
        event(new BrokerRejected($broker->fresh(), $reason));
        
        // Send notification
        $this->notificationService->sendVerificationRejected($broker->fresh(), $reason, $rejectedBy);
        
        return $broker->fresh();
    }

    /**
     * Assign manager to broker.
     * 
     * @param int $brokerId Broker ID
     * @param int $managerId Manager User ID
     * @return Broker
     */
    public function assignManager(int $brokerId, int $managerId)
    {
        $broker = Broker::findOrFail($brokerId);
        
        // Verify manager role
        $manager = User::where('id', $managerId)
            ->where('role', 'manager')
            ->firstOrFail();
        
        // One broker can have only one manager (direct assignment)
        // Note: assigned_manager_id is not in fillable (removed for security), so we use direct assignment
        $broker->assigned_manager_id = $managerId;
        $broker->save();
        
        // CRITICAL: Delete all old pivot table entries for this broker first
        // This ensures old managers can't see this broker after reassignment
        DB::table('manager_broker_assignments')
            ->where('broker_id', $brokerId)
            ->delete();
        
        // Add new entry to pivot table for historical tracking
        DB::table('manager_broker_assignments')->insert([
            'broker_id' => $brokerId,
            'manager_id' => $managerId,
            'assigned_at' => now(),
        ]);
        
        // Reload broker with relationships to ensure assignedManager is available
        return Broker::with(['assignedManager'])->findOrFail($brokerId);
    }

    /**
     * Remove manager assignment from broker.
     * IMPORTANT: This removes BOTH direct assignment (assigned_manager_id) AND pivot table entries.
     * 
     * @param int $brokerId Broker ID
     * @param int|null $managerId Specific manager ID to remove, or null to remove all assignments
     * @return Broker
     */
    public function removeManager(int $brokerId, ?int $managerId = null)
    {
        $broker = Broker::findOrFail($brokerId);
        
        // Remove direct assignment (assigned_manager_id) if this manager is assigned OR if no specific manager specified
        // Note: assigned_manager_id is not in fillable (removed for security), so we use direct assignment
        if (!$managerId || $broker->assigned_manager_id == $managerId) {
            $broker->assigned_manager_id = null;
            $broker->save();
        }
        
        // CRITICAL: Remove from pivot table (manager_broker_assignments) to ensure complete removal
        if ($managerId) {
            // Remove specific manager assignment from pivot table
            DB::table('manager_broker_assignments')
                ->where('broker_id', $brokerId)
                ->where('manager_id', $managerId)
                ->delete();
        } else {
            // Remove all manager assignments for this broker from pivot table
            DB::table('manager_broker_assignments')
                ->where('broker_id', $brokerId)
                ->delete();
        }
        
        // Reload broker with relationships to ensure assignedManager is properly cleared
        return Broker::with(['assignedManager'])->findOrFail($brokerId);
    }

    /**
     * Remove all broker assignments from manager.
     * 
     * @param int $managerId Manager User ID
     * @return int Number of brokers removed
     */
    public function removeAllBrokersFromManager(int $managerId)
    {
        // Remove all direct assignments (assigned_manager_id)
        // Note: assigned_manager_id is not in fillable, so we use DB query directly for bulk update
        DB::table('brokers')
            ->where('assigned_manager_id', $managerId)
            ->update(['assigned_manager_id' => null]);
        
        // Remove all pivot table entries (manager_broker_assignments)
        $pivotRemoved = DB::table('manager_broker_assignments')
            ->where('manager_id', $managerId)
            ->delete();
        
        return $pivotRemoved;
    }

    /**
     * Update broker status (active/inactive/suspended).
     * 
     * @param int $id Broker ID
     * @param string $status Status: active, inactive, suspended
     * @return Broker
     */
    public function updateStatus(int $id, string $status)
    {
        $broker = Broker::findOrFail($id);
        
        $broker->update(['status' => $status]);
        
        // Deactivate user account if status is inactive or suspended
        if (in_array($status, ['inactive', 'suspended']) && $broker->user) {
            $broker->user->update(['is_active' => false]);
        } elseif ($status === 'active' && $broker->user) {
            $broker->user->update(['is_active' => true]);
        }
        
        return $broker->fresh();
    }

    /**
     * Create user account for a broker.
     * 
     * @param Broker $broker
     * @param array $data Optional additional data (username, pin)
     * @return User
     */
    protected function createBrokerUser(Broker $broker, array $data = [])
    {
        // Use provided username or company_name as username
        $username = $data['username'] ?? trim($broker->company_name);
        
        // Use provided PIN or generate cryptographically secure random PIN
        // Using random_int() for cryptographically secure random number generation
        // This prevents predictable PINs and collisions between users
        if (isset($data['pin']) && !empty($data['pin'])) {
            $pin = $data['pin'];
        } else {
            $pinLength = 6; // Use 6 digits for better security (10^6 = 1,000,000 combinations)
            $pin = str_pad(random_int(0, pow(10, $pinLength) - 1), $pinLength, '0', STR_PAD_LEFT);
        }
        
        // Use contact number as phone number
        $phoneNumber = $data['phone_number'] ?? $broker->contact_number;
        
        // Check if user already exists
        $existingUser = User::where('broker_id', $broker->id)
            ->orWhere(function($query) use ($username, $phoneNumber) {
                $query->where('username', $username)
                      ->where('phone_number', $phoneNumber);
            })
            ->first();
        
        if ($existingUser) {
            // Update existing user
            $existingUser->update([
                'broker_id' => $broker->id,
                'is_active' => true,
            ]);
            return $existingUser;
        }
        
        // Create new user
        $user = User::create([
            'username' => $username,
            'phone_number' => $phoneNumber,
            'pin' => $pin,
            'role' => 'broker',
            'broker_id' => $broker->id,
            'is_active' => true,
        ]);
        
        return $user;
    }

    /**
     * Get brokers with filters and role-based visibility.
     * 
     * @param array $filters Filter criteria
     * @param User|null $user Current user for role-based filtering
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getBrokers(array $filters = [], ?User $user = null)
    {
        // Use role-based visibility scope
        $user = $user ?? auth()->user();
        $query = Broker::with(['user', 'assignedManager', 'employees', 'customers'])
            ->visibleTo($user);
        
        // Verification status filter
        if (isset($filters['verification_status']) && $filters['verification_status']) {
            $query->where('verification_status', $filters['verification_status']);
        }
        
        // Registration type filter
        if (isset($filters['registration_type']) && $filters['registration_type']) {
            $query->where('registration_type', $filters['registration_type']);
        }
        
        // Status filter
        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }
        
        // Manager filter
        if (isset($filters['manager_id']) && $filters['manager_id']) {
            $query->where('assigned_manager_id', $filters['manager_id']);
        }
        
        // Search filter
        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('contact_number', 'like', "%{$search}%")
                  ->orWhere('alternate_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get broker statistics for admin dashboard.
     * 
     * @param int $brokerId Broker ID
     * @return array
     */
    public function getBrokerStats(int $brokerId)
    {
        $broker = Broker::findOrFail($brokerId);
        
        return [
            'total_customers' => $broker->customers()->count(),
            'active_customers' => $broker->customers()->where('is_expired', false)->count(),
            'expired_customers' => $broker->customers()->where('is_expired', true)->count(),
            'total_employees' => $broker->employees()->count(),
            'status_breakdown' => $broker->customers()
                ->selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'last_activity' => $broker->last_activity_at,
            'assigned_manager' => $broker->assignedManager,
        ];
    }
}
