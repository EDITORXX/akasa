<?php

namespace App\Http\Controllers;

use App\Models\BrokerEmployee;
use App\Models\Broker;
use App\Services\EmployeeService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Broker Employee Controller
 * 
 * Handles CRUD operations for broker employees/associates.
 */
class BrokerEmployeeController extends Controller
{
    protected $employeeService;
    protected $notificationService;

    public function __construct(EmployeeService $employeeService, NotificationService $notificationService)
    {
        $this->employeeService = $employeeService;
        $this->notificationService = $notificationService;
    }

    /**
     * Display list of employees for a broker.
     * 
     * @param Request $request
     * @param int $brokerId Broker ID
     * @return \Illuminate\View\View
     */
    public function index(Request $request, int $brokerId)
    {
        $user = auth()->user();
        $broker = \App\Models\Broker::findOrFail($brokerId);
        
        // Check if user can view employees of this broker
        $policy = new \App\Policies\BrokerEmployeePolicy();
        if (!$policy->viewAny($user, $brokerId)) {
            abort(403, 'You do not have permission to view employees of this broker.');
        }
        $broker = Broker::findOrFail($brokerId);
        
        // Check access
        $user = auth()->user();
        if ($user->isBroker() && $broker->user_id !== $user->id) {
            abort(403, 'You can only view your own employees.');
        }
        
        $filters = [
            'status' => $request->get('status'),
            'search' => $request->get('search'),
        ];
        
        $employees = $this->employeeService->getEmployees($brokerId, $filters);
        
        return view('brokers.employees.index', [
            'broker' => $broker,
            'employees' => $employees,
            'filters' => $filters,
        ]);
    }

    /**
     * Show form to add new employee.
     * 
     * @param int $brokerId Broker ID
     * @return \Illuminate\View\View
     */
    public function create(int $brokerId)
    {
        $broker = Broker::findOrFail($brokerId);
        
        // Check access
        $user = auth()->user();
        if ($user->isBroker() && $broker->user_id !== $user->id) {
            abort(403, 'You can only add employees to your own broker account.');
        }
        
        return view('brokers.employees.create', ['broker' => $broker]);
    }

    /**
     * Store new employee.
     * 
     * @param Request $request
     * @param int $brokerId Broker ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, int $brokerId)
    {
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'employee_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'pin' => 'nullable|string|min:4|max:10',
            'notes' => 'nullable|string',
            'send_invite' => 'nullable|boolean',
        ]);
        
        try {
            $result = $this->employeeService->create(
                $request->all(),
                $brokerId,
                auth()->id()
            );
            
            $employee = $result['employee'];
            $pin = $result['pin'];
            
            // Send notification if requested
            if ($request->has('send_invite')) {
                $broker = Broker::findOrFail($brokerId);
                $this->notificationService->sendEmployeeAdded($broker, $employee, $pin);
                
                // TODO: Send SMS/Email invite
            }
            
            return redirect()->route('brokers.employees.index', $brokerId)
                ->with('success', 'Employee added successfully. PIN: ' . $pin)
                ->with('pin', $pin); // Store PIN in session for display
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show employee details.
     * 
     * @param int $brokerId Broker ID
     * @param int $id Employee ID
     * @return \Illuminate\View\View
     */
    public function show(int $brokerId, int $id)
    {
        $broker = Broker::findOrFail($brokerId);
        $employee = BrokerEmployee::where('broker_id', $brokerId)
            ->with(['user', 'customers'])
            ->findOrFail($id);
        
        return view('brokers.employees.show', [
            'broker' => $broker,
            'employee' => $employee,
        ]);
    }

    /**
     * Reset employee PIN.
     * 
     * @param Request $request
     * @param int $brokerId Broker ID
     * @param int $id Employee ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPin(Request $request, int $brokerId, int $id)
    {
        $request->validate([
            'new_pin' => 'nullable|string|min:4|max:10',
        ]);
        
        try {
            $result = $this->employeeService->resetPin(
                $id,
                auth()->id(),
                $request->get('new_pin')
            );
            
            $employee = $result['employee'];
            $pin = $result['pin'];
            
            // Send notification
            $broker = Broker::findOrFail($brokerId);
            $this->notificationService->sendPinReset($broker, $employee, $pin);
            
            return back()->with('success', 'PIN reset successfully. New PIN: ' . $pin)
                ->with('pin', $pin);
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Deactivate employee.
     * 
     * @param int $brokerId Broker ID
     * @param int $id Employee ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deactivate(int $brokerId, int $id)
    {
        try {
            $this->employeeService->deactivate($id, auth()->id());
            
            return back()->with('success', 'Employee deactivated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Activate employee.
     * 
     * @param int $brokerId Broker ID
     * @param int $id Employee ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function activate(int $brokerId, int $id)
    {
        try {
            $this->employeeService->activate($id, auth()->id());
            
            return back()->with('success', 'Employee activated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete employee.
     * 
     * @param int $brokerId Broker ID
     * @param int $id Employee ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int $brokerId, int $id)
    {
        try {
            $this->employeeService->delete($id, auth()->id());
            
            return redirect()->route('brokers.employees.index', $brokerId)
                ->with('success', 'Employee deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

