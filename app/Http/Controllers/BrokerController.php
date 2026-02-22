<?php

namespace App\Http\Controllers;

use App\Models\Broker;
use App\Models\User;
use App\Services\BrokerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Broker Controller
 * 
 * Handles all CRUD operations for brokers/associates.
 * Uses BrokerService for business logic.
 */
class BrokerController extends Controller
{
    protected $brokerService;

    /**
     * Constructor - inject BrokerService.
     * 
     * @param BrokerService $brokerService
     */
    public function __construct(BrokerService $brokerService)
    {
        $this->brokerService = $brokerService;
    }

    /**
     * Display a listing of brokers.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = [
            'verification_status' => $request->get('verification_status'),
            'registration_type' => $request->get('registration_type'),
            'status' => $request->get('status'),
            'manager_id' => $request->get('manager_id'),
            'search' => $request->get('search'),
        ];

        $brokers = $this->brokerService->getBrokers($filters, $user);

        // Get managers for filter dropdown
        $managers = User::where('role', 'manager')->get();

        return view('brokers.index', [
            'brokers' => $brokers,
            'filters' => $filters,
            'managers' => $managers,
        ]);
    }

    /**
     * Show the form for creating a new broker (Admin only).
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $managers = User::where('role', 'manager')->get();
        return view('brokers.create', ['managers' => $managers]);
    }

    /**
     * Store a newly created broker (Admin registration).
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'registration_type' => 'required|in:firm,individual',
            'company_name' => 'required|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'alternate_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'account_details' => 'nullable|string',
            'gst' => 'nullable|string|max:50',
            'rera_reg_no' => 'nullable|string|max:255',
            'documents' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'username' => 'nullable|string|max:255|unique:users,username',
            'phone_number' => 'nullable|string|max:20|unique:users,phone_number',
            'pin' => 'nullable|string|min:4|max:10',
            'auto_verify' => 'nullable|boolean',
            'assigned_manager_id' => 'nullable|exists:users,id',
            'status' => 'nullable|in:active,inactive,suspended',
        ]);

        try {
            $data = $request->all();
            
            // Handle document upload
            if ($request->hasFile('documents')) {
                $file = $request->file('documents');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/brokers'), $fileName);
                $data['documents_path'] = 'uploads/brokers/' . $fileName;
            }

            // Auto verify if admin checked the option
            $autoVerify = $request->has('auto_verify') && auth()->user()->isAdmin();

            $broker = $this->brokerService->create($data, auth()->id(), $autoVerify);

            // Assign manager if provided
            if ($request->assigned_manager_id) {
                $this->brokerService->assignManager($broker->id, $request->assigned_manager_id);
            }

            return redirect()->route('brokers.index')
                ->with('success', 'Channel partner created successfully' . ($autoVerify ? ' and verified.' : '.'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create broker: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified broker (Profile view).
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $broker = Broker::with([
            'user', 
            'assignedManager', 
            'employees', 
            'customers',
            'verifiedBy'
        ])->findOrFail($id);

        // Role-based access control using policy
        $user = auth()->user();
        $policy = new \App\Policies\BrokerPolicy();
        if (!$policy->view($user, $broker)) {
            abort(403, 'You do not have permission to view this broker.');
        }
        
        // Legacy check (keeping for backward compatibility)
        if ($user->isBroker() && $broker->user_id !== $user->id) {
            abort(403, 'You can only view your own profile.');
        }

        // Get statistics
        $stats = $this->brokerService->getBrokerStats($id);

        // Get managers for assignment dropdown (admin only)
        $managers = [];
        if (auth()->user()->isAdmin()) {
            $managers = User::where('role', 'manager')->get();
        }

        return view('brokers.show', [
            'broker' => $broker,
            'stats' => $stats,
            'managers' => $managers,
        ]);
    }

    /**
     * Show the form for editing the specified broker.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $broker = Broker::findOrFail($id);
        $user = auth()->user();
        
        // Check if user can edit this broker
        $canEdit = false;
        if ($user->isAdmin()) {
            $canEdit = true;
        } elseif ($user->isBroker() && 
                  $broker->user_id === $user->id && 
                  $broker->verification_status === 'verified') {
            // Check admin setting for broker profile editing
            $setting = \App\Models\GeneralSetting::where('key', 'broker_profile_editing_enabled')->first();
            $canEdit = $setting && $setting->value === '1';
        }
        
        if (!$canEdit) {
            abort(403, 'You do not have permission to edit this broker profile.');
        }
        
        $managers = [];
        // Only show managers dropdown if admin is editing
        if ($user->isAdmin()) {
            $managers = User::where('role', 'manager')->get();
        }
        
        return view('brokers.edit', [
            'broker' => $broker,
            'managers' => $managers,
            'isSelfEdit' => $user->isBroker() && $broker->user_id === $user->id,
        ]);
    }

    /**
     * Update the specified broker.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $broker = Broker::findOrFail($id);
        
        // Base validation rules
        $rules = [
            'registration_type' => 'required|in:firm,individual',
            'company_name' => 'required|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'alternate_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'account_details' => 'nullable|string',
            'gst' => 'nullable|string|max:50',
            'rera_reg_no' => 'nullable|string|max:255',
            'documents' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'assigned_manager_id' => 'nullable|exists:users,id',
            'status' => 'nullable|in:active,inactive,suspended',
            // Individual-specific fields (always validated if provided, but nullable for updates)
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'aadhar_number' => 'nullable|string|size:12|regex:/^[0-9]{12}$/',
            'pan_number' => 'nullable|string|size:10|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
        ];
        
        $request->validate($rules);
        $user = auth()->user();
        
        // Check permission
        $canEdit = false;
        if ($user->isAdmin()) {
            $canEdit = true;
        } elseif ($user->isBroker() && 
                  $broker->user_id === $user->id && 
                  $broker->verification_status === 'verified') {
            $canEdit = \App\Models\GeneralSetting::getValue('broker_profile_editing_enabled', '0') === '1';
        }
        
        if (!$canEdit) {
            abort(403, 'You do not have permission to edit this broker profile.');
        }
        
        try {
            $data = $request->all();
            
            // For broker self-edit, restrict what they can change
            $isSelfEdit = $user->isBroker() && $broker->user_id === $user->id;
            
            // Brokers cannot change registration type, status, or manager assignment
            if ($isSelfEdit) {
                unset($data['registration_type']);
                unset($data['status']);
                unset($data['assigned_manager_id']);
                unset($data['owner_name']); // Individual doesn't need owner_name, it's same as company_name
            }
            
            // Handle document upload (admin only)
            if ($user->isAdmin() && $request->hasFile('documents')) {
                if ($broker->documents_path && file_exists(public_path($broker->documents_path))) {
                    unlink(public_path($broker->documents_path));
                }
                
                $file = $request->file('documents');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/brokers'), $fileName);
                $data['documents_path'] = 'uploads/brokers/' . $fileName;
            }
            
            // Handle photo upload for individual
            if ($broker->registration_type === 'individual' && $request->hasFile('photo')) {
                if ($broker->photo && file_exists(public_path($broker->photo))) {
                    unlink(public_path($broker->photo));
                }
                
                $photo = $request->file('photo');
                $uploadPath = public_path('uploads/brokers/photos');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $photoName = time() . '_' . $photo->getClientOriginalName();
                $photo->move($uploadPath, $photoName);
                $data['photo'] = 'uploads/brokers/photos/' . $photoName;
            }
            
            // For individual, set owner_name = company_name
            if ($broker->registration_type === 'individual' || ($user->isAdmin() && $request->registration_type === 'individual')) {
                $data['owner_name'] = $data['company_name'];
            }
            
            // Individual-specific fields
            if ($broker->registration_type === 'individual' || ($user->isAdmin() && $request->registration_type === 'individual')) {
                if ($request->has('aadhar_number')) {
                    $data['aadhar_number'] = $request->aadhar_number;
                }
                if ($request->has('pan_number')) {
                    $data['pan_number'] = strtoupper($request->pan_number);
                }
            }

            // Get current manager assignment BEFORE update (to prevent security bypass)
            // Remove assigned_manager_id from $data to prevent mass assignment bypass
            $currentManagerId = $broker->assigned_manager_id;
            unset($data['assigned_manager_id']); // Prevent mass assignment bypass
            
            $broker = $this->brokerService->update($id, $data);

            // Update manager assignment (admin only) - handled separately for security
            if ($user->isAdmin() && $request->has('assigned_manager_id')) {
                if ($request->assigned_manager_id) {
                    // Assign new manager (this will also update pivot table)
                    $this->brokerService->assignManager($id, $request->assigned_manager_id);
                } else {
                    // Remove manager assignment
                    // Only remove if there was a current manager assigned (don't remove all if null)
                    if ($currentManagerId) {
                        // Remove specific manager (both direct and pivot table)
                        $this->brokerService->removeManager($id, $currentManagerId);
                    } else {
                        // No direct manager assigned, just clear any potential direct assignment
                        // Note: assigned_manager_id is not in fillable, so we use direct assignment
                        $broker->assigned_manager_id = null;
                        $broker->save();
                        // Don't remove pivot table entries - they may be legitimate assignments
                    }
                }
            }

            return redirect()->route('brokers.show', $id)
                ->with('success', 'Channel partner updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update broker: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified broker.
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'You do not have permission to delete brokers.');
        }

        try {
            $this->brokerService->delete($id);

            return redirect()->route('brokers.index')
                ->with('success', 'Channel partner deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete broker: ' . $e->getMessage()]);
        }
    }

    /**
     * Verify a broker (admin only).
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verify($id)
    {
        try {
            $this->brokerService->verify($id, auth()->id());

            return back()->with('success', 'Channel partner verified successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to verify broker: ' . $e->getMessage()]);
        }
    }

    /**
     * Reject a broker (admin only).
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $this->brokerService->reject($id, auth()->id(), $request->get('reason', ''));

            return back()->with('success', 'Channel partner rejected.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to reject broker: ' . $e->getMessage()]);
        }
    }

    /**
     * Assign manager to broker.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function assignManager(Request $request, $id)
    {
        $request->validate([
            'manager_id' => 'required|exists:users,id',
        ]);

        try {
            $this->brokerService->assignManager($id, $request->manager_id);

            return back()->with('success', 'Manager assigned successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to assign manager: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove manager from broker.
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeManager($id)
    {
        try {
            $this->brokerService->removeManager($id);

            return back()->with('success', 'Manager removed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to remove manager: ' . $e->getMessage()]);
        }
    }

    /**
     * Update broker status.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended',
        ]);

        try {
            $this->brokerService->updateStatus($id, $request->status);

            return back()->with('success', 'Channel partner status updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update status: ' . $e->getMessage()]);
        }
    }
}
