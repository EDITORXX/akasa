<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;

/**
 * Visit Service
 * 
 * Handles all business logic related to site visits.
 * In the current system, visits are tracked via the visit_date field in customers table.
 * This service can be extended for more complex visit management if needed.
 */
class VisitService
{
    /**
     * Schedule a visit for a lead.
     * 
     * @param int $customerId Customer/Lead ID
     * @param string $visitDate Visit date (Y-m-d format)
     * @return Customer
     */
    public function scheduleVisit(int $customerId, string $visitDate)
    {
        $customer = Customer::findOrFail($customerId);
        
        $customer->update([
            'visit_date' => $visitDate,
        ]);
        
        return $customer->fresh();
    }

    /**
     * Update visit date.
     * 
     * @param int $customerId Customer/Lead ID
     * @param string|null $visitDate Visit date (Y-m-d format) or null to clear
     * @return Customer
     */
    public function updateVisit(int $customerId, ?string $visitDate = null)
    {
        $customer = Customer::findOrFail($customerId);
        
        $customer->update([
            'visit_date' => $visitDate,
        ]);
        
        return $customer->fresh();
    }

    /**
     * Get upcoming visits.
     * 
     * @param int $days Number of days ahead to look
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUpcomingVisits(int $days = 30)
    {
        return Customer::whereNotNull('visit_date')
            ->where('visit_date', '>=', now())
            ->where('visit_date', '<=', now()->addDays($days))
            ->orderBy('visit_date', 'asc')
            ->get();
    }

    /**
     * Get visits for a specific date range.
     * 
     * @param string $startDate Start date (Y-m-d)
     * @param string $endDate End date (Y-m-d)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getVisitsByDateRange(string $startDate, string $endDate)
    {
        return Customer::whereNotNull('visit_date')
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->orderBy('visit_date', 'asc')
            ->get();
    }
}

