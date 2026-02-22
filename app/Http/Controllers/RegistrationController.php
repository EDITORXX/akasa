<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Broker;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\LockInService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Registration Controller
 * 
 * Handles public registration forms for customers and brokers.
 * These forms don't require authentication.
 */
class RegistrationController extends Controller
{
    protected $notificationService;
    protected $lockInService;

    public function __construct(NotificationService $notificationService, LockInService $lockInService)
    {
        $this->notificationService = $notificationService;
        $this->lockInService = $lockInService;
    }

    /**
     * Show customer registration form.
     * 
     * @return \Illuminate\View\View
     */
    public function showCustomerForm()
    {
        // Get all verified brokers (firms and individuals) for selection
        $firms = \App\Models\Broker::where('verification_status', 'verified')
            ->where('registration_type', 'firm')
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get();
        
        $individuals = \App\Models\Broker::where('verification_status', 'verified')
            ->where('registration_type', 'individual')
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get();
        
        // Combine for Associate Firm dropdown
        $allBrokers = $firms->merge($individuals);
        
        // Get dynamic form fields
        $formFields = \App\Models\FormConfiguration::getFieldsGroupedBySection('customer_registration');
        
        return view('registration.customer', [
            'brokers' => $allBrokers,
            'firms' => $firms,
            'individuals' => $individuals,
            'formFields' => $formFields,
        ]);
    }

    /**
     * Handle customer registration.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function registerCustomer(Request $request)
    {
        $request->validate([
            'registration_type' => 'required|in:direct_visit,associate_firm,individual',
            'client_name' => 'required|string|max:255',
            'client_contact_number' => 'required|string|max:20',
            'broker_id' => 'required_if:registration_type,associate_firm,individual|nullable|exists:brokers,id',
            'employee_name' => 'required_if:registration_type,associate_firm|nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'current_living_city' => 'nullable|string|max:255',
            'visit_date' => 'nullable|date',
            'preferred_size' => 'nullable|string|max:255',
            'client_budget' => 'nullable|numeric|min:0',
            'finalize_time_period' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remark' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                $uploadPath = public_path('uploads/customers');
                // Create directory if it doesn't exist
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move($uploadPath, $imageName);
                $imagePath = 'uploads/customers/' . $imageName;
            }

            // Determine if direct visit based on registration type
            $isDirectVisit = ($request->registration_type === 'direct_visit');
            
            // Get broker info
            $brokerId = null;
            
            if ($request->registration_type === 'associate_firm' && $request->broker_id) {
                // For associate firm, use selected broker
                $brokerId = $request->broker_id;
            } elseif ($request->registration_type === 'individual' && $request->broker_id) {
                // For individual, use selected broker
                $brokerId = $request->broker_id;
            }

            // Create customer lead
            $customerData = [
                'registration_type' => $request->registration_type,
                'is_direct_visit' => $isDirectVisit,
                'client_name' => $request->client_name,
                'client_contact_number' => $request->client_contact_number,
                'phone_normalized' => preg_replace('/[^0-9]/', '', $request->client_contact_number),
                'occupation' => $request->occupation,
                'current_living_city' => $request->current_living_city,
                'visit_date' => $request->visit_date,
                'image_path' => $imagePath,
                'preferred_size' => $request->preferred_size,
                'client_budget' => $request->client_budget,
                'budget_currency' => $request->budget_currency ?? 'lakhs',
                'finalize_time_period' => $request->finalize_time_period,
                'purpose' => $request->purpose,
                'remark' => $request->remark,
                'employee_name' => $request->employee_name ?? null,
                'broker_id' => $brokerId,
                'status' => 'new', // New registrations start in 'new' status
                'is_duplicate' => false,
                'is_expired' => false,
                'lead_source' => 'public_form',
            ];

            $customer = Customer::create($customerData);

            // Create lock-in period for the customer
            try {
                $this->lockInService->createLock($customer->fresh());
            } catch (\Exception $e) {
                // Log error but don't fail registration if lock creation fails
                \Log::warning('Lock-in creation failed for customer ' . $customer->id . ': ' . $e->getMessage());
            }

            DB::commit();

            return redirect()->route('registration.customer')
                ->with('success', 'Your customer is registered');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Customer registration failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all()
            ]);
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show broker registration form.
     * 
     * @return \Illuminate\View\View
     */
    public function showBrokerForm()
    {
        return view('registration.broker');
    }

    /**
     * Handle broker registration.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function registerBroker(Request $request)
    {
        // Dynamic validation based on registration type
        $validationRules = [
            'registration_type' => 'required|in:firm,individual',
            'company_name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'account_details' => 'nullable|string',
            'gst' => 'nullable|string|max:50',
            'rera_reg_no' => 'nullable|string|max:255',
        ];

        // Individual-specific validation
        if ($request->registration_type === 'individual') {
            $validationRules['aadhar_number'] = 'nullable|string|max:20|regex:/^[0-9]*$/';
            $validationRules['pan_number'] = 'nullable|string|regex:/^[A-Z0-9]*$/';
            $validationRules['photo'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
        }

        $request->validate($validationRules);

        try {
            DB::beginTransaction();

            // Auto-generate username from company_name/name
            $baseUsername = strtolower(str_replace(' ', '_', $request->company_name));
            $username = $baseUsername;
            $counter = 1;
            
            // Ensure username is unique
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . '_' . $counter;
                $counter++;
            }

            // Generate cryptographically secure random PIN (4-6 digits)
            // Using random_int() for cryptographically secure random number generation
            // This prevents predictable PINs and collisions between users
            $pinLength = 6; // Use 6 digits for better security (10^6 = 1,000,000 combinations)
            $pin = str_pad(random_int(0, pow(10, $pinLength) - 1), $pinLength, '0', STR_PAD_LEFT);

            // Handle photo upload for individual
            $photoPath = null;
            if ($request->hasFile('photo') && $request->registration_type === 'individual') {
                $uploadPath = public_path('uploads/brokers/photos');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $photo = $request->file('photo');
                $photoName = time() . '_' . $photo->getClientOriginalName();
                $photo->move($uploadPath, $photoName);
                $photoPath = 'uploads/brokers/photos/' . $photoName;
            }

            // Create user account for broker
            $user = User::create([
                'username' => $username,
                'name' => $request->company_name,
                'phone_number' => $request->contact_number,
                'pin' => $pin,
                'role' => 'broker',
                'assigned_by' => null,
                'broker_id' => null,
                'is_active' => false, // Inactive until verified
            ]);

            // Create broker record
            $brokerData = [
                'registration_type' => $request->registration_type,
                'company_name' => $request->company_name,
                'address' => $request->address,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'account_details' => $request->account_details,
                'gst' => $request->gst,
                'rera_reg_no' => $request->rera_reg_no,
                'user_id' => $user->id,
                'verification_status' => 'pending',
                'status' => 'inactive', // Inactive until verified
            ];

            // Add individual-specific fields
            if ($request->registration_type === 'individual') {
                $brokerData['aadhar_number'] = $request->aadhar_number;
                $brokerData['pan_number'] = strtoupper($request->pan_number);
                $brokerData['photo'] = $photoPath;
            }

            $broker = Broker::create($brokerData);

            // Update user with broker_id
            $user->update(['broker_id' => $broker->id]);

            DB::commit();

            // Fire broker registered event for email automation
            event(new \App\Events\BrokerRegistered($broker));

            // Send registration successful notification
            $this->notificationService->sendRegistrationSuccessful($broker);

            return redirect()->route('registration.broker')
                ->with('success', 'Registration successful! Your account is pending verification. You will be notified once approved.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()])
                ->withInput();
        }
    }
}

