<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Broker;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * Auth Controller
 * 
 * Handles authentication for the CRM system.
 * Uses session-based authentication (not token-based).
 * 
 * Login requires: username, phone_number, and PIN
 */
class AuthController extends Controller
{
    protected $activityLog;

    public function __construct(ActivityLogService $activityLog)
    {
        $this->activityLog = $activityLog;
    }
    /**
     * Show login form.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showLoginForm(Request $request)
    {
        // Get role from route name
        $routeName = $request->route()->getName();
        $role = 'crm'; // default
        
        if (str_contains($routeName, 'admin')) {
            $role = 'admin';
        } elseif (str_contains($routeName, 'manager')) {
            $role = 'manager';
        } elseif (str_contains($routeName, 'broker')) {
            $role = 'broker';
        } elseif (str_contains($routeName, 'crm')) {
            $role = 'crm';
        }
        
        return view("auth.login-{$role}", ['role' => $role]);
    }

    /**
     * Handle login request.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Get role from route name
        $routeName = $request->route()->getName();
        $expectedRole = null;
        
        if (str_contains($request->url(), '/admin/login')) {
            $expectedRole = 'admin';
        } elseif (str_contains($request->url(), '/manager/login')) {
            $expectedRole = 'manager';
        } elseif (str_contains($request->url(), '/broker/login')) {
            $expectedRole = 'broker';
        } elseif (str_contains($request->url(), '/crm/login')) {
            $expectedRole = 'crm';
        }
        
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'phone' => 'required|string',
            'pin' => 'nullable|string', // PIN is optional but validated if provided
        ]);

        // Find user by username and phone
        $user = User::where('username', $request->username)
            ->where('phone_number', $request->phone)
            ->first();

        // Check if user exists
        if (!$user) {
            return back()->withErrors(['credentials' => 'Invalid credentials'])->withInput();
        }

        // Check if user is active
        if (!$user->is_active) {
            return back()->withErrors(['credentials' => 'Account is inactive'])->withInput();
        }

        // Check PIN if provided (allows quick login without PIN, but validates if PIN is entered)
        if ($request->filled('pin') && $request->pin !== $user->pin) {
            return back()->withErrors(['credentials' => 'Invalid PIN'])->withInput();
        }
        
        // Security: If user has a PIN set (not null and not empty), PIN is required
        // This prevents bypass when PIN is NULL in database - users with PIN must provide it
        $userHasPin = !is_null($user->pin) && trim($user->pin) !== '';
        if ($userHasPin && !$request->filled('pin')) {
            return back()->withErrors(['pin' => 'PIN is required for this account'])->withInput();
        }

        // Block broker employee login - only broker login is allowed
        if ($user->role === 'broker_employee') {
            return back()->withErrors(['credentials' => 'Channel Partner Employee Login Disable'])->withInput();
        }

        // Verify role matches (if role-specific login)
        if ($expectedRole && $user->role !== $expectedRole) {
            $roleNames = [
                'admin' => 'Admin',
                'manager' => 'Manager',
                'broker' => 'Channel Partner',
                'crm' => 'CRM'
            ];
            return back()->withErrors(['credentials' => "This login is for {$roleNames[$expectedRole]} users only. Please use the correct login page."])->withInput();
        }

        // Check broker verification status
        if ($user->role === 'broker' && $user->broker_id) {
            $broker = Broker::find($user->broker_id);
            if ($broker) {
                if ($broker->verification_status === 'pending' || $broker->verification_status === null) {
                    return back()->withErrors(['credentials' => 'Your registration is under verification. Please wait for approval.'])->withInput();
                } elseif ($broker->verification_status === 'rejected') {
                    return back()->withErrors(['credentials' => 'Your registration has been rejected. Please contact support.'])->withInput();
                }
            }
        }

        // Login user (session-based)
        Auth::login($user, true); // true = remember me

        // Store user data in session
        Session::put('user_id', $user->id);
        Session::put('username', $user->username);
        Session::put('role', $user->role);
        Session::put('broker_id', $user->broker_id);

        // Store flag to check for popups on next page load (will be cleared by frontend)
        // Note: We keep it in session so the frontend can check it
        Session::put('check_announcement_popups', true);

        // Redirect based on role
        return redirect()->route('dashboard.index');
    }

    /**
     * Show centralized login form (for all roles).
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showCentralizedLogin(Request $request)
    {
        // If already authenticated, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        
        return view('auth.login');
    }

    /**
     * Handle centralized login request (for all roles).
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function centralizedLogin(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'phone' => 'required|string',
            'pin' => 'nullable|string',
        ]);

        // Find user by username and phone (no role restriction)
        // Normalize phone number (remove spaces, dashes, parentheses, plus signs)
        $normalizedPhone = preg_replace('/[\s\-\(\)\+]/', '', $request->phone);
        
        // Try to find user - first exact match, then normalized match
        $user = User::where('username', $request->username)
            ->where(function($query) use ($request, $normalizedPhone) {
                $query->where('phone_number', $request->phone)
                      ->orWhereRaw('REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone_number, " ", ""), "-", ""), "(", ""), ")", ""), "+", "") = ?', [$normalizedPhone]);
            })
            ->first();

        // Check if user exists
        if (!$user) {
            // Log failed login attempt with more details for debugging
            \Log::warning('Login attempt failed', [
                'username' => $request->username,
                'phone' => $request->phone,
                'normalized_phone' => $normalizedPhone,
                'ip' => $request->ip(),
            ]);
            $this->activityLog->logAuth('failed_login', null, 'Invalid username or phone number: ' . $request->username);
            return back()->withErrors(['credentials' => 'Invalid username or phone number'])->withInput();
        }

        // Check if user is active
        if (!$user->is_active) {
            $this->activityLog->logAuth('failed_login', $user->id, 'Account inactive');
            return back()->withErrors(['credentials' => 'Your account is inactive. Please contact administrator.'])->withInput();
        }

        // Check PIN if provided
        if ($request->filled('pin') && $request->pin !== $user->pin) {
            $this->activityLog->logAuth('failed_login', $user->id, 'Invalid PIN');
            return back()->withErrors(['pin' => 'Invalid PIN'])->withInput();
        }
        
        // Security: If user has a PIN set (not null and not empty), PIN is required
        // This prevents bypass when PIN is NULL in database - users with PIN must provide it
        // This matches the role-specific login logic for consistency
        $userHasPin = !is_null($user->pin) && trim($user->pin) !== '';
        if ($userHasPin && !$request->filled('pin')) {
            $this->activityLog->logAuth('failed_login', $user->id, 'PIN required but not provided');
            return back()->withErrors(['pin' => 'PIN is required for your account. Please enter your PIN.'])->withInput();
        }

        // Block broker employee login - only broker login is allowed
        if ($user->role === 'broker_employee') {
            $this->activityLog->logAuth('failed_login', $user->id, 'Channel Partner Employee Login Disable');
            return back()->withErrors(['credentials' => 'Channel Partner Employee Login Disable'])->withInput();
        }

        // Check if role login is enabled
        $roleAccessService = app(\App\Services\RoleAccessService::class);
        $roleLoginCheck = $roleAccessService->canRoleLogin($user->role);
        
        if (!$roleLoginCheck['allowed']) {
            $this->activityLog->logAuth('failed_login', $user->id, 'Role login disabled: ' . $roleLoginCheck['message']);
            return back()->withErrors(['credentials' => $roleLoginCheck['message']])->withInput();
        }

        // Check support access (only for support role)
        if ($user->role === 'support') {
            $supportAccessService = app(\App\Services\SupportAccessService::class);
            $accessCheck = $supportAccessService->canSupportLogin($user);
            
            if (!$accessCheck['allowed']) {
                $this->activityLog->logAuth('failed_login', $user->id, 'Support access denied: ' . $accessCheck['message']);
                return back()->withErrors(['credentials' => $accessCheck['message']])->withInput();
            }
        }

        // Check channel partner verification status (only for broker role)
        if ($user->role === 'broker' && $user->broker_id) {
            $broker = Broker::find($user->broker_id);
            if ($broker) {
                if ($broker->verification_status === 'pending' || $broker->verification_status === null) {
                    $this->activityLog->logAuth('failed_login', $user->id, 'Channel partner verification pending');
                    return back()->withErrors(['credentials' => 'Your channel partner registration is under verification. Please wait for approval.'])->withInput();
                } elseif ($broker->verification_status === 'rejected') {
                    $this->activityLog->logAuth('failed_login', $user->id, 'Channel partner registration rejected');
                    return back()->withErrors(['credentials' => 'Your channel partner registration has been rejected. Please contact support.'])->withInput();
                }
            }
        }

        // Login user (session-based)
        Auth::login($user, $request->filled('remember')); // Remember me if checked

        // Store user data in session
        Session::put('user_id', $user->id);
        Session::put('username', $user->username);
        Session::put('role', $user->role);
        Session::put('broker_id', $user->broker_id);

        // Store flag to check for popups on next page load
        Session::put('check_announcement_popups', true);

        // Log successful login
        $this->activityLog->logAuth('login', $user->id);

        // Redirect Super Admin to Super Admin dashboard
        if ($user->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard')->with('success', 'Welcome back, ' . ($user->name ?? $user->username) . '! You have Super Admin access.');
        }

        // Redirect support users to restricted dashboard
        if ($user->role === 'support') {
            return redirect()->route('support.dashboard')->with('success', 'Welcome back, ' . ($user->name ?? $user->username) . '! You have restricted support access.');
        }

        // Redirect to dashboard (dashboard will automatically show based on role)
        return redirect()->route('dashboard.index')->with('success', 'Welcome back, ' . ($user->name ?? $user->username) . '!');
    }

    /**
     * Handle logout request.
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        $user = auth()->user();
        $userId = $user ? $user->id : null;
        
        // Log logout before clearing session
        if ($userId) {
            $this->activityLog->logAuth('logout', $userId);
        }
        
        Auth::logout();
        Session::flush();
        
        // Redirect to centralized login
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}

