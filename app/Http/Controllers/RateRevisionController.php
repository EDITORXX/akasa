<?php

namespace App\Http\Controllers;

use App\Models\Broker;
use App\Models\Customer;
use App\Services\EmailAutomationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RateRevisionController extends Controller
{
    protected $automationService;

    public function __construct(EmailAutomationService $automationService)
    {
        $this->automationService = $automationService;
    }

    /**
     * Show rate revision form for brokers.
     */
    public function showRateRevisionForm()
    {
        $brokers = Broker::where('verification_status', 'verified')
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get();

        return view('admin.rate-revision.broker', compact('brokers'));
    }

    /**
     * Send rate revision email to selected brokers.
     */
    public function sendRateRevisionToBroker(Request $request)
    {
        $request->validate([
            'new_rate' => 'required|numeric|min:0',
            'revision_date' => 'required|date',
            'admin_notes' => 'nullable|string|max:1000',
            'broker_ids' => 'required|array|min:1',
            'broker_ids.*' => 'exists:brokers,id',
        ]);

        try {
            $brokers = Broker::whereIn('id', $request->broker_ids)
                ->where('verification_status', 'verified')
                ->where('status', 'active')
                ->get();

            if ($brokers->isEmpty()) {
                return back()->withErrors(['error' => 'No valid brokers selected.'])->withInput();
            }

            $successCount = 0;
            $failedCount = 0;

            foreach ($brokers as $broker) {
                try {
                    // Trigger rate revision automation for each broker
                    $this->automationService->triggerAutomation('rate_revision_broker', [
                        'broker_id' => $broker->id,
                        'new_rate' => $request->new_rate,
                        'revision_date' => $request->revision_date,
                        'admin_notes' => $request->admin_notes ?? '',
                        'date' => now()->format('Y-m-d'),
                    ]);

                    $successCount++;
                } catch (\Exception $e) {
                    Log::error("Failed to send rate revision email to broker {$broker->id}: " . $e->getMessage());
                    $failedCount++;
                }
            }

            $message = "Rate revision emails sent to {$successCount} broker(s).";
            if ($failedCount > 0) {
                $message .= " Failed to send to {$failedCount} broker(s).";
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error("Rate revision email error: " . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to send rate revision emails: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Show rate revision alert form for visited customers.
     */
    public function showCustomerAlertForm()
    {
        // Get count of customers with visits (visit_date is not null or has broker_id)
        $visitedCustomersCount = Customer::where(function($q) {
                $q->whereNotNull('visit_date')
                  ->orWhereNotNull('broker_id');
            })
            ->whereNotNull('broker_id')
            ->whereHas('broker', function($q) {
                $q->where('verification_status', 'verified')
                  ->where('status', 'active');
            })
            ->distinct()
            ->count();

        return view('admin.rate-revision.customer-alert', [
            'visitedCustomersCount' => $visitedCustomersCount,
        ]);
    }

    /**
     * Send rate revision alert to all visited customers.
     */
    public function sendRateRevisionToVisitedCustomers(Request $request)
    {
        $request->validate([
            'new_rate' => 'required|numeric|min:0',
            'revision_date' => 'required|date',
            'admin_notes' => 'nullable|string|max:1000',
            'broker_id' => 'nullable|exists:brokers,id', // Optional filter by broker
        ]);

        try {
            // Get customers who have visits (visit_date is not null or has broker_id)
            $query = Customer::where(function($q) {
                    $q->whereNotNull('visit_date')
                      ->orWhereNotNull('broker_id');
                })
                ->whereNotNull('broker_id')
                ->whereHas('broker', function($q) {
                    $q->where('verification_status', 'verified')
                      ->where('status', 'active');
                });

            // Optional filter by specific broker
            if ($request->broker_id) {
                $query->where('broker_id', $request->broker_id);
            }

            $customers = $query->get();

            if ($customers->isEmpty()) {
                return back()->withErrors(['error' => 'No visited customers found.'])->withInput();
            }

            $successCount = 0;
            $failedCount = 0;

            foreach ($customers as $customer) {
                try {
                    // Trigger rate revision customer alert automation
                    $this->automationService->triggerAutomation('rate_revision_customer_alert', [
                        'customer_id' => $customer->id,
                        'broker_id' => $customer->broker_id,
                        'new_rate' => $request->new_rate,
                        'revision_date' => $request->revision_date,
                        'admin_notes' => $request->admin_notes ?? '',
                        'date' => now()->format('Y-m-d'),
                    ]);

                    $successCount++;
                } catch (\Exception $e) {
                    Log::error("Failed to send rate revision alert to customer {$customer->id}: " . $e->getMessage());
                    $failedCount++;
                }
            }

            $message = "Rate revision alerts sent to {$successCount} customer(s).";
            if ($failedCount > 0) {
                $message .= " Failed to send to {$failedCount} customer(s).";
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error("Rate revision customer alert error: " . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to send rate revision alerts: ' . $e->getMessage()])->withInput();
        }
    }
}

