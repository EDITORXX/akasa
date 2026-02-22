<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LeadStatusHistory;
use App\Models\User;
use App\Models\Broker;
use App\Helpers\PhoneHelper;
use App\Services\NotificationService;
use App\Services\LockInService;
use App\Services\DuplicateNotificationService;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

/**
 * Lead Service (Enhanced)
 * 
 * Handles all business logic related to leads (customers).
 * Integrates with:
 * - DuplicateDetectionService for duplicate detection
 * - ImageProcessingService for image handling
 * - LeadAssignmentService for auto-assignment
 * - PhoneMaskingService for privacy
 */
class LeadService
{
    protected $duplicateDetection;
    protected $imageProcessing;
    protected $leadAssignment;
    protected $phoneMasking;
    protected $notificationService;
    protected $lockInService;
    protected $duplicateNotificationService;
    protected $activityLog;

    public function __construct(
        DuplicateDetectionService $duplicateDetection,
        ImageProcessingService $imageProcessing,
        LeadAssignmentService $leadAssignment,
        PhoneMaskingService $phoneMasking,
        NotificationService $notificationService,
        LockInService $lockInService,
        DuplicateNotificationService $duplicateNotificationService,
        ActivityLogService $activityLog
    ) {
        $this->duplicateDetection = $duplicateDetection;
        $this->imageProcessing = $imageProcessing;
        $this->leadAssignment = $leadAssignment;
        $this->phoneMasking = $phoneMasking;
        $this->notificationService = $notificationService;
        $this->lockInService = $lockInService;
        $this->duplicateNotificationService = $duplicateNotificationService;
        $this->activityLog = $activityLog;
    }

    /**
     * Create a new lead with comprehensive duplicate detection and assignment.
     * 
     * @param array $data Lead data
     * @param int $userId User ID who is creating the lead
     * @param array $options Additional options (skip_duplicate_check, skip_assignment, etc.)
     * @return array ['customer' => Customer, 'duplicate_info' => array, 'assignment_info' => array]
     * @throws \Exception
     */
    public function create(array $data, int $userId, array $options = [])
    {
        DB::beginTransaction();
        
        try {
            // Normalize phone number
            $phoneNormalized = PhoneHelper::normalize($data['client_contact_number'] ?? '');
            
            // Detect duplicates (unless skipped)
            $duplicateInfo = ['duplicate_id' => null, 'confidence' => null, 'matches' => []];
            if (!($options['skip_duplicate_check'] ?? false)) {
                $duplicateInfo = $this->duplicateDetection->detect($data);
            }
            
            // Handle multiple images
            $imagesData = $this->processImages($data);
            
            // Determine lead source
            $user = User::find($userId);
            if (!$user) {
                throw new \InvalidArgumentException("User with ID {$userId} not found. Cannot create lead.");
            }
            $leadSource = $this->determineLeadSource($user, $data);
            
            // Normalize budget currency
            $budgetCurrency = $data['budget_currency'] ?? 'lakhs';
            $budgetCurrency = $budgetCurrency ? strtolower($budgetCurrency) : null;

            // Prepare customer data
            $customerData = [
                'registration_type' => $data['registration_type'] ?? null,
                'is_direct_visit' => $data['is_direct_visit'] ?? ($data['registration_type'] === 'direct_visit'),
                'client_name' => $data['client_name'],
                'client_contact_number' => $data['client_contact_number'],
                'phone_normalized' => $phoneNormalized,
                'email' => $data['email'] ?? null,
                'alternate_contact' => $data['alternate_contact'] ?? null,
                'occupation' => $data['occupation'] ?? null,
                'current_living_city' => $data['current_living_city'] ?? null,
                'preferred_locality' => $data['preferred_locality'] ?? null,
                'visit_date' => $data['visit_date'] ?? null,
                'preferred_size' => $data['preferred_size'] ?? null,
                'client_budget' => $data['client_budget'] ?? null,
                'budget_min' => $data['budget_min'] ?? null,
                'budget_max' => $data['budget_max'] ?? null,
                'budget_currency' => $budgetCurrency,
                'budget_note' => $data['budget_note'] ?? null,
                'finalize_time_period' => $data['finalize_time_period'] ?? null,
                'purpose' => $data['purpose'] ?? null,
                'remark' => $data['remark'] ?? null,
                'broker_id' => $data['broker_id'] ?? null,
                'employee_id' => $data['employee_id'] ?? null,
                'submitted_by' => $userId,
                'lead_source' => $leadSource,
                'referral_code' => $data['referral_code'] ?? null,
                // New leads start with 'new' status to follow proper workflow progression
                // Status progression: new -> follow-up -> visit-done -> interested -> etc.
                'status' => $data['status'] ?? 'new',
                'is_duplicate' => $duplicateInfo['duplicate_id'] ? true : false,
                'duplicate_of_lead_id' => $duplicateInfo['duplicate_id'],
                'duplicate_confidence' => $duplicateInfo['confidence'],
                'duplicate_match_details' => $duplicateInfo['match_details'],
                'duplicate_checked_at' => now(),
                'images' => $imagesData['images'] ?? null,
                'image_thumbnails' => $imagesData['thumbnails'] ?? null,
                'image_path' => $imagesData['primary_image'] ?? null, // Backward compatibility
            ];
            
            $customer = Customer::create($customerData);
            
            // Log activity (internal)
            $this->logActivity($customer->id, 'created', 'Lead created', $userId);
            
            // Log to activity logs (comprehensive)
            $this->activityLog->logLead(
                'create',
                $customer->id,
                "Lead created: {$customer->client_name} (Lead #{$customer->id})",
                null,
                ['client_name' => $customer->client_name, 'phone' => $customer->client_contact_number, 'broker_id' => $customer->broker_id],
                $userId
            );
            
            // Handle duplicate marking
            if ($duplicateInfo['duplicate_id']) {
                $this->handleDuplicate($customer, $duplicateInfo);
                
                // Log duplicate detection
                $this->activityLog->logDuplicateDetection(
                    $customer->id,
                    $duplicateInfo['duplicate_id'],
                    "Duplicate lead detected: {$customer->client_name} (Lead #{$customer->id}) matches existing Lead #{$duplicateInfo['duplicate_id']}",
                    $userId
                );
            }
            
            // Auto-assign lead (unless skipped or already assigned)
            $assignmentInfo = ['assigned_to' => null, 'mode' => null, 'reason' => null];
            if (!($options['skip_assignment'] ?? false) && !$customer->assigned_manager_id) {
                $assignmentInfo = $this->leadAssignment->assignLead($customer, [
                    'broker_id' => $data['broker_id'] ?? null,
                    'manager_id' => $data['assigned_manager_id'] ?? null,
                    'assignment_mode' => $data['assignment_mode'] ?? null,
                ]);
                
                // Update customer with assignment info
                if ($assignmentInfo['assigned_to']) {
                    $customer->update([
                        'assigned_manager_id' => $assignmentInfo['assigned_to']->id,
                        'assignment_mode' => $assignmentInfo['mode'],
                        'assignment_reason' => $assignmentInfo['reason'],
                        'assigned_at' => now(),
                    ]);
                }
            }
            
            // Send notifications
            if ($customer->broker_id) {
                $broker = Broker::find($customer->broker_id);
                if ($broker) {
                    if ($customer->is_direct_visit) {
                        $this->notificationService->sendDirectVisitAssigned($broker, $customer);
                    } else {
                        $this->notificationService->sendNewLead($broker, $customer);
                    }
                }
            }
            
            // Create lock-in if not skipped
            if (!($options['skip_lock_in'] ?? false)) {
                $this->lockInService->createLock($customer->fresh(), [
                    'owner_type' => $data['lock_owner_type'] ?? null,
                    'owner_id' => $data['lock_owner_id'] ?? null,
                ]);
            }

            // Check for duplicate within lock-in period and send notifications
            if ($duplicateInfo['duplicate_id']) {
                $originalLead = Customer::find($duplicateInfo['duplicate_id']);
                if ($originalLead && $originalLead->isLocked()) {
                    // Original lead is locked - send duplicate notification
                    $this->duplicateNotificationService->sendDuplicateNotification(
                        $customer,
                        $originalLead,
                        $user
                    );
                    
                    // Log duplicate within lock-in period
                    $this->activityLog->log(
                        'duplicate_within_lockin',
                        "Duplicate lead detected within lock-in period: {$customer->client_name} (Lead #{$customer->id}) for locked Lead #{$originalLead->id}",
                        'Customer',
                        $originalLead->id,
                        null,
                        ['duplicate_lead_id' => $customer->id, 'duplicate_broker' => $user?->username ?? 'Unknown'],
                        'warning',
                        null,
                        $userId
                    );
                }
            }
            
            DB::commit();
            
            return [
                'customer' => $customer->fresh(),
                'duplicate_info' => $duplicateInfo,
                'assignment_info' => $assignmentInfo,
                'images_data' => $imagesData,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update an existing lead.
     * 
     * @param int $id Lead ID
     * @param array $data Updated data
     * @param int|null $userId User making the update
     * @return Customer
     * @throws \Exception
     */
    public function update(int $id, array $data, ?int $userId = null)
    {
        DB::beginTransaction();
        
        try {
            $customer = Customer::findOrFail($id);
            $userId = $userId ?? auth()->id();
            
            // Re-check duplicates if phone/name changed
            if (isset($data['client_contact_number']) || isset($data['client_name'])) {
                $duplicateInfo = $this->duplicateDetection->detect($data, $id);
                
                if ($duplicateInfo['duplicate_id'] && !$customer->is_false_positive) {
                    $data['is_duplicate'] = true;
                    $data['duplicate_of_lead_id'] = $duplicateInfo['duplicate_id'];
                    $data['duplicate_confidence'] = $duplicateInfo['confidence'];
                    $data['duplicate_match_details'] = $duplicateInfo['match_details'];
                    $data['duplicate_checked_at'] = now();
                }
            }
            
            // Normalize budget currency if provided
            if (array_key_exists('budget_currency', $data)) {
                $data['budget_currency'] = $data['budget_currency'] ? strtolower($data['budget_currency']) : null;
            }

            // Handle image updates
            if (isset($data['images']) && is_array($data['images'])) {
                $imagesData = $this->processImages(['images' => $data['images']]);
                $data['images'] = $imagesData['images'] ?? $customer->images;
                $data['image_thumbnails'] = $imagesData['thumbnails'] ?? $customer->image_thumbnails;
            }
            
            $oldValues = $customer->only(array_keys($data));
            $customer->update($data);
            
            // Log activity (internal)
            $this->logActivity($id, 'updated', 'Lead updated', $userId);
            
            // Log to activity logs (comprehensive)
            $this->activityLog->logLead(
                'update',
                $customer->id,
                "Lead updated: {$customer->client_name} (Lead #{$customer->id})",
                $oldValues,
                $data,
                $userId
            );
            
            DB::commit();
            
            return $customer->fresh();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete a lead.
     * 
     * @param int $id Lead ID
     * @return bool
     * @throws \Exception
     */
    public function delete(int $id)
    {
        $customer = Customer::findOrFail($id);
        $userId = auth()->id();
        $customerData = $customer->toArray();
        
        // Delete images
        if ($customer->images) {
            foreach ($customer->images as $imagePath) {
                $this->imageProcessing->deleteImage($imagePath);
            }
        }
        
        if ($customer->image_path) {
            $this->imageProcessing->deleteImage($customer->image_path);
        }
        
        // Log deletion before deleting
        $this->activityLog->logLead(
            'delete',
            $id,
            "Lead deleted: {$customer->client_name} (Lead #{$id})",
            $customerData,
            null,
            $userId
        );
        
        return $customer->delete();
    }

    /**
     * Process images (single or multiple).
     * 
     * @param array $data
     * @return array
     */
    protected function processImages(array $data): array
    {
        $images = [];
        $thumbnails = [];
        $primaryImage = null;
        
        // Handle multiple images
        if (isset($data['images']) && is_array($data['images'])) {
            $processed = $this->imageProcessing->processMultipleImages($data['images']);
            
            foreach ($processed['success'] as $img) {
                $images[] = $img['path'];
                $thumbnails[] = $img['thumbnail'];
                if (!$primaryImage) {
                    $primaryImage = $img['path'];
                }
            }
        }
        
        // Handle single image (backward compatibility)
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $processed = $this->imageProcessing->processImage($data['image']);
            $images[] = $processed['path'];
            $thumbnails[] = $processed['thumbnail'];
            $primaryImage = $processed['path'];
        }
        
        return [
            'images' => $images,
            'thumbnails' => $thumbnails,
            'primary_image' => $primaryImage,
        ];
    }

    /**
     * Determine lead source based on user role and data.
     * 
     * @param User $user
     * @param array $data
     * @return string
     */
    protected function determineLeadSource(User $user, array $data): string
    {
        if ($user->isAdmin()) {
            return 'admin';
        }
        
        if ($user->isBroker()) {
            return 'broker';
        }
        
        if ($user->isCrm()) {
            return 'crm';
        }
        
        if (isset($data['employee_id']) && $data['employee_id']) {
            return 'employee';
        }
        
        if (isset($data['is_direct_visit']) && $data['is_direct_visit']) {
            return 'walk_in';
        }
        
        return 'public';
    }

    /**
     * Handle duplicate detection result.
     * 
     * @param Customer $customer
     * @param array $duplicateInfo
     * @return void
     */
    protected function handleDuplicate(Customer $customer, array $duplicateInfo): void
    {
        if ($duplicateInfo['confidence'] === 'high') {
            // High confidence - mark as duplicate immediately
            $customer->update([
                'is_duplicate' => true,
                'duplicate_of_lead_id' => $duplicateInfo['duplicate_id'],
            ]);
            
            // TODO: Send notification to admin/CRM
        } else {
            // Medium/Low confidence - flag for review
            // Lead is created but flagged
            // TODO: Send notification to CRM for review
        }
    }

    /**
     * Update lead status.
     * 
     * @param int $id Lead ID
     * @param string $status New status
     * @param string|null $notes Optional notes
     * @param int $userId User ID making the change
     * @return Customer
     */
    public function updateStatus(int $id, string $status, ?string $notes = null, int $userId)
    {
        DB::beginTransaction();
        
        try {
            $customer = Customer::findOrFail($id);
            $oldStatus = $customer->status;
            
            $customer->update(['status' => $status]);
            
            // Add to status history
            LeadStatusHistory::create([
                'customer_id' => $id,
                'status' => $status,
                'notes' => $notes,
                'created_by' => $userId,
            ]);
            
            // Log activity (internal)
            $this->logActivity($id, 'status_changed', "Status changed from {$oldStatus} to {$status}", $userId);
            
            // Log to activity logs (comprehensive)
            $this->activityLog->logLead(
                'status_change',
                $customer->id,
                "Lead status changed: {$customer->client_name} (Lead #{$customer->id}) from '{$oldStatus}' to '{$status}'",
                ['old_status' => $oldStatus],
                ['new_status' => $status, 'notes' => $notes],
                $userId
            );
            
            // TODO: Send notifications based on status change
            
            DB::commit();
            
            return $customer->fresh();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Log activity for audit trail.
     * 
     * @param int $customerId
     * @param string $action
     * @param string $description
     * @param int $userId
     * @return void
     */
    protected function logActivity(int $customerId, string $action, string $description, int $userId): void
    {
        $customer = Customer::find($customerId);
        if (!$customer) {
            return;
        }
        
        $log = $customer->activity_log ?? [];
        $log[] = [
            'action' => $action,
            'description' => $description,
            'user_id' => $userId,
            'user_name' => User::find($userId)->username ?? 'Unknown',
            'timestamp' => now()->toIso8601String(),
        ];
        
        // Keep only last 100 entries
        if (count($log) > 100) {
            $log = array_slice($log, -100);
        }
        
        $customer->update(['activity_log' => $log]);
    }

    /**
     * Get leads with filters and pagination.
     * 
     * @param array $filters Filter criteria
     * @param int $perPage Items per page
     * @param User|null $user Current user for role-based filtering
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getLeads(array $filters = [], int $perPage = 15, ?User $user = null)
    {
        // Use role-based visibility scope
        $user = $user ?? auth()->user();
        $query = Customer::visibleTo($user);
        
        // Apply filters
        if (isset($filters['status'])) {
            if ($filters['status'] === 'expired') {
                $query->where('is_expired', true);
            } else {
                $query->where('status', $filters['status']);
            }
        }
        
        if (isset($filters['broker_id'])) {
            $query->where('broker_id', $filters['broker_id']);
        }
        
        if (isset($filters['lead_source'])) {
            $query->where('lead_source', $filters['lead_source']);
        }
        
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                  ->orWhere('client_contact_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('employee_name', 'like', "%{$search}%");
            });
        }
        
        if (isset($filters['is_duplicate'])) {
            $query->where('is_duplicate', $filters['is_duplicate']);
        }
        
        if (isset($filters['is_direct_visit'])) {
            $query->where('is_direct_visit', $filters['is_direct_visit']);
        }
        
        // Order by created_at desc
        $query->orderBy('created_at', 'desc');
        
        return $query->paginate($perPage);
    }

    /**
     * Mark duplicate as false positive.
     * 
     * @param int $leadId
     * @return void
     */
    public function markAsFalsePositive(int $leadId): void
    {
        $this->duplicateDetection->markAsFalsePositive($leadId);
        $this->logActivity($leadId, 'false_positive', 'Marked as false positive duplicate', auth()->id());
    }

    /**
     * Get masked phone for display.
     * 
     * @param Customer $customer
     * @param User|null $viewer
     * @return string
     */
    public function getMaskedPhone(Customer $customer, ?User $viewer = null): string
    {
        return $this->phoneMasking->getMaskedPhone($customer, $viewer);
    }
}
