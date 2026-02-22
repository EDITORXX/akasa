<?php

namespace App\Http\Controllers;

use App\Services\VisitService;
use Illuminate\Http\Request;

/**
 * Visit Controller
 * 
 * Handles visit scheduling and management.
 * Visits are tracked via the visit_date field in customers table.
 */
class VisitController extends Controller
{
    protected $visitService;

    /**
     * Constructor - inject VisitService.
     * 
     * @param VisitService $visitService
     */
    public function __construct(VisitService $visitService)
    {
        $this->visitService = $visitService;
    }

    /**
     * Display a listing of visits.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->addDays(30)->format('Y-m-d'));

        $visits = $this->visitService->getVisitsByDateRange($startDate, $endDate);

        return view('visits.index', [
            'visits' => $visits,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    /**
     * Show the form for scheduling a visit.
     * 
     * @param int $customerId
     * @return \Illuminate\View\View
     */
    public function create($customerId)
    {
        return view('visits.create', ['customerId' => $customerId]);
    }

    /**
     * Schedule a visit.
     * 
     * @param Request $request
     * @param int $customerId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $customerId)
    {
        $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
        ]);

        try {
            $this->visitService->scheduleVisit($customerId, $request->visit_date);

            return redirect()->route('leads.show', $customerId)
                ->with('success', 'Visit scheduled successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to schedule visit: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Update visit date.
     * 
     * @param Request $request
     * @param int $customerId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $customerId)
    {
        $request->validate([
            'visit_date' => 'nullable|date',
        ]);

        try {
            $this->visitService->updateVisit($customerId, $request->visit_date);

            return back()->with('success', 'Visit updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update visit: ' . $e->getMessage()]);
        }
    }
}

