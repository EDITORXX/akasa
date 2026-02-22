<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\LeadService;
use App\Services\LockInService;
use App\Http\Requests\LeadRequest;
use Illuminate\Http\Request;

/**
 * Lead Controller
 * 
 * Handles all CRUD operations for leads (customers).
 * Uses LeadService for business logic.
 * 
 * Routes:
 * - GET /leads - List all leads
 * - GET /leads/create - Show create form
 * - POST /leads - Store new lead
 * - GET /leads/{id} - Show lead details
 * - GET /leads/{id}/edit - Show edit form
 * - PUT/PATCH /leads/{id} - Update lead
 * - DELETE /leads/{id} - Delete lead
 */
class LeadController extends Controller
{
    protected $leadService;
    protected $lockInService;

    /**
     * Constructor - inject services.
     * 
     * @param LeadService $leadService
     * @param LockInService $lockInService
     */
    public function __construct(LeadService $leadService, LockInService $lockInService)
    {
        $this->leadService = $leadService;
        $this->lockInService = $lockInService;
    }

    /**
     * Display a listing of leads.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $filters = [
            'status' => $request->get('status'),
            'broker_id' => $request->get('broker_id'),
            'search' => $request->get('search'),
            'is_duplicate' => $request->get('is_duplicate'),
            'is_direct_visit' => $request->get('is_direct_visit'),
        ];

        $perPage = $request->get('per_page', 50);
        $showAll = false;
        
        // Handle "all" option - use proper pagination with reasonable limit
        if ($perPage === 'all' || $perPage === 'All') {
            $showAll = true;
            $perPage = 1000; // Reasonable limit to prevent memory exhaustion (can be adjusted)
        } else {
            // Validate per_page to only allow 50, 100, 200, or 'all'
            $perPage = (int)$perPage;
            if (!in_array($perPage, [50, 100, 200])) {
                $perPage = 50; // Default to 50
            }
        }

        $leads = $this->leadService->getLeads($filters, $perPage, $user);

        return view('leads.index', [
            'leads' => $leads,
            'filters' => $filters,
            'perPage' => $perPage,
        ]);
    }

    /**
     * Show the form for creating a new lead.
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('leads.create');
    }

    /**
     * Store a newly created lead.
     * 
     * @param LeadRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LeadRequest $request)
    {
        try {
            $lead = $this->leadService->create($request->validated(), auth()->id());

            return redirect()->route('leads.index')
                ->with('success', 'Lead created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create lead: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified lead.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $lead = Customer::with(['broker', 'employee', 'submittedBy', 'statusHistory' => function($query) {
            $query->orderBy('created_at', 'desc')->with('createdBy');
        }, 'duplicateOf', 'lockInAudits'])
            ->findOrFail($id);
        $user = auth()->user();
        
        // Check if user can view this lead
        $policy = new \App\Policies\CustomerPolicy();
        if (!$policy->view($user, $lead)) {
            abort(403, 'You do not have permission to view this lead.');
        }

        // Get effective lock-in period from configuration
        $lockInConfigService = app(\App\Services\LockInConfigurationService::class);
        $effectiveLockInConfig = $lockInConfigService->getEffectiveLockInPeriodForLead($lead);

        // Determine lock owner and status (used by both JSON and view responses)
        $lockedByName = 'N/A';
        $lockedByType = '';
        
        if ($lead->lock_owner_type && $lead->lock_owner_id) {
            if ($lead->lock_owner_type === 'associate') {
                $employee = \App\Models\BrokerEmployee::find($lead->lock_owner_id);
                if ($employee) {
                    $lockedByName = $employee->employee_name;
                    $lockedByType = 'Individual/Associate';
                }
            } elseif ($lead->lock_owner_type === 'broker') {
                $broker = \App\Models\Broker::find($lead->lock_owner_id);
                if ($broker) {
                    $lockedByName = $broker->company_name;
                    $lockedByType = 'Channel Partner';
                }
            } elseif ($lead->lock_owner_type === 'manager') {
                $manager = \App\Models\User::find($lead->lock_owner_id);
                if ($manager) {
                    $lockedByName = $manager->name ?? $manager->username;
                    $lockedByType = 'Manager';
                }
            } elseif ($lead->lock_owner_type === 'system') {
                $lockedByName = 'System';
                $lockedByType = 'System';
            }
        } elseif ($lead->is_direct_visit && $lead->assigned_manager_id) {
            $manager = \App\Models\User::find($lead->assigned_manager_id);
            if ($manager) {
                $lockedByName = $manager->name ?? $manager->username;
                $lockedByType = 'Direct Visit (Manager)';
            }
        } elseif ($lead->employee_id) {
            $employee = $lead->employee;
            if ($employee) {
                $lockedByName = $employee->employee_name;
                $lockedByType = 'Individual/Associate';
            }
        } elseif ($lead->broker_id) {
            $broker = $lead->broker;
            if ($broker) {
                $lockedByName = $broker->company_name;
                $lockedByType = 'Channel Partner';
            }
        }
        
        $daysRemaining = null;
        $lockStatus = 'not_locked';
        if ($lead->isLocked()) {
            $daysRemaining = $lead->getDaysUntilExpiry() ?? 0;
            $lockStatus = $daysRemaining > 0 ? 'locked' : 'expiring';
        } elseif ($lead->lock_state === 'expired') {
            $lockStatus = 'expired';
        }

        // Return JSON if API request
        if (request()->wantsJson() || request()->is('api/*') || request()->header('Accept') === 'application/json') {
            // Get masked phone number
            $phoneMaskingService = app(\App\Services\PhoneMaskingService::class);
            $maskedPhone = $phoneMaskingService->getMaskedPhone($lead, $user);
            
            return response()->json([
                'id' => $lead->id,
                'client_name' => $lead->client_name,
                'client_contact_number' => $maskedPhone,
                'registration_type' => $lead->registration_type,
                'occupation' => $lead->occupation,
                'current_living_city' => $lead->current_living_city,
                'visit_date' => $lead->visit_date?->format('Y-m-d'),
                'visit_date_formatted' => $lead->visit_date?->format('F d, Y'),
                'preferred_size' => $lead->preferred_size,
                'client_budget' => $lead->client_budget ? (float)$lead->client_budget : null,
                'budget_currency' => $lead->budget_currency,
                'budget_currency_label' => $lead->budget_currency_label,
                'formatted_budget' => $lead->formatted_budget,
                'status' => $lead->status,
                'remark' => $lead->remark,
                'purpose' => $lead->purpose,
                'finalize_time_period' => $lead->finalize_time_period,
                'broker' => $lead->broker ? ['company_name' => $lead->broker->company_name] : null,
                'employee' => $lead->employee ? ['employee_name' => $lead->employee->employee_name] : null,
                'employee_name' => $lead->employee_name,
                'status_history' => $lead->statusHistory->map(function($history) {
                    return [
                        'status' => $history->status,
                        'notes' => $history->notes,
                        'created_at' => $history->created_at->format('M d, Y H:i'),
                        'created_by' => $history->createdBy?->username ?? 'System',
                    ];
                })->toArray(),
                'can_edit' => $user->isAdmin() || $user->isCrm(),
                'effective_lock_in_period' => $effectiveLockInConfig['lock_duration_days'],
                'lock_in_config_type' => $effectiveLockInConfig['config_type'],
                'lock_in_config_source' => $effectiveLockInConfig['config_source'] ?? '',
                'lockin_start' => $lead->lockin_start?->format('Y-m-d'),
                'lockin_start_formatted' => $lead->lockin_start?->format('F d, Y'),
                'lockin_end' => $lead->lockin_end?->format('Y-m-d'),
                'lockin_end_formatted' => $lead->lockin_end?->format('F d, Y'),
                'locked_by_name' => $lockedByName,
                'locked_by_type' => $lockedByType,
                'days_remaining' => $daysRemaining,
                'lock_status' => $lockStatus,
                'is_expired' => $lead->isExpired(),
                'is_locked' => $lead->isLocked(),
                'lock_effective_days' => $lead->lock_effective_days,
            ]);
        }

        return view('leads.show', [
            'lead' => $lead,
            'effectiveLockInConfig' => $effectiveLockInConfig,
            'lockedByName' => $lockedByName,
            'lockedByType' => $lockedByType,
            'daysRemaining' => $daysRemaining,
            'lockStatus' => $lockStatus,
        ]);
    }

    /**
     * Show the form for editing the specified lead.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $lead = Customer::findOrFail($id);

        return view('leads.edit', ['lead' => $lead]);
    }

    /**
     * Update the specified lead.
     * 
     * @param LeadRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(LeadRequest $request, $id)
    {
        try {
            $lead = $this->leadService->update($id, $request->validated());

            return redirect()->route('leads.index')
                ->with('success', 'Lead updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update lead: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified lead.
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $this->leadService->delete($id);

            return redirect()->route('leads.index')
                ->with('success', 'Lead deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete lead: ' . $e->getMessage()]);
        }
    }

    /**
     * Update lead status.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        try {
            $this->leadService->updateStatus(
                $id,
                $request->status,
                $request->notes,
                auth()->id()
            );

            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true,
                    'message' => 'Status updated successfully.',
                ]);
            }

            return back()->with('success', 'Status updated successfully.');
        } catch (\Exception $e) {
            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update status: ' . $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['error' => 'Failed to update status: ' . $e->getMessage()]);
        }
    }

    /**
     * Force unlock a lead.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceUnlock(Request $request, $id)
    {
        $request->validate([
            'justification' => 'required|string|min:10|max:500',
        ]);

        try {
            $customer = Customer::findOrFail($id);
            
            // Check if locked
            if (!$customer->isLocked()) {
                return back()->withErrors(['error' => 'This lead is not currently locked.']);
            }
            
            $this->lockInService->forceUnlock(
                $customer,
                auth()->user(),
                $request->justification
            );

            return back()->with('success', 'Lead unlocked successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Check if lead can be reassigned.
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkReassignPermission($id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $result = $this->lockInService->canReassign($customer, auth()->user());
            
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'allowed' => false,
                'reason' => $e->getMessage(),
            ], 500);
        }
    }
}

