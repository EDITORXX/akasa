<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Report;
use App\Models\ReportExecution;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReportService
{
    /**
     * Generate report data based on template configuration.
     */
    public function generateReportData(Report $report, array $additionalFilters = [])
    {
        $query = Customer::query();
        
        // Apply filters from template
        $filters = array_merge($report->filters ?? [], $additionalFilters);
        $query = $this->applyFilters($query, $filters);
        
        // Apply role-based access
        $user = auth()->user();
        $query = $this->applyRoleBasedAccess($query, $user);
        
        // Select columns
        $columns = $report->selected_columns ?? [];
        $query = $this->buildSelectQuery($query, $columns);
        
        // Apply grouping
        if (!empty($report->grouping)) {
            $query = $this->applyGrouping($query, $report->grouping);
        }
        
        // Apply sorting
        if (!empty($report->sorting)) {
            $query = $this->applySorting($query, $report->sorting);
        }
        
        return $query->get();
    }

    /**
     * Apply filters to query.
     */
    protected function applyFilters($query, array $filters)
    {
        foreach ($filters as $filter) {
            $field = $filter['field'] ?? null;
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? null;
            
            if (!$field || $value === null) continue;
            
            switch ($operator) {
                case 'equals':
                    $query->where($field, $value);
                    break;
                case 'not_equals':
                    $query->where($field, '!=', $value);
                    break;
                case 'contains':
                    $query->where($field, 'like', "%{$value}%");
                    break;
                case 'starts_with':
                    $query->where($field, 'like', "{$value}%");
                    break;
                case 'ends_with':
                    $query->where($field, 'like', "%{$value}");
                    break;
                case 'greater_than':
                    $query->where($field, '>', $value);
                    break;
                case 'less_than':
                    $query->where($field, '<', $value);
                    break;
                case 'between':
                    if (isset($value['from']) && isset($value['to'])) {
                        $query->whereBetween($field, [$value['from'], $value['to']]);
                    }
                    break;
                case 'in':
                    if (is_array($value)) {
                        $query->whereIn($field, $value);
                    }
                    break;
                case 'not_in':
                    if (is_array($value)) {
                        $query->whereNotIn($field, $value);
                    }
                    break;
                case 'is_null':
                    $query->whereNull($field);
                    break;
                case 'is_not_null':
                    $query->whereNotNull($field);
                    break;
            }
        }
        
        return $query;
    }

    /**
     * Apply role-based access restrictions.
     */
    protected function applyRoleBasedAccess($query, $user)
    {
        switch ($user->role) {
            case 'manager':
                // Get assigned broker IDs
                $assignedBrokerIds = DB::table('manager_broker_assignments')
                    ->where('manager_id', $user->id)
                    ->pluck('broker_id')
                    ->toArray();
                
                $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                    ->pluck('id')
                    ->toArray();
                
                $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
                
                $query->where(function($q) use ($user, $allAssignedBrokerIds) {
                    $q->where('assigned_manager_id', $user->id)
                      ->where('is_direct_visit', true)
                      ->orWhereIn('broker_id', $allAssignedBrokerIds);
                });
                break;
                
            case 'broker':
                $query->where('broker_id', $user->broker_id);
                break;
                
            case 'crm':
                // CRM can see all leads (no restriction for now)
                break;
        }
        
        return $query;
    }

    /**
     * Build SELECT query with custom columns.
     */
    protected function buildSelectQuery($query, array $columns)
    {
        // Add necessary joins
        $query->leftJoin('brokers', 'customers.broker_id', '=', 'brokers.id')
              ->leftJoin('broker_employees', 'customers.employee_id', '=', 'broker_employees.id')
              ->leftJoin('users as owner', 'customers.submitted_by', '=', 'owner.id')
              ->leftJoin('users as creator', 'customers.submitted_by', '=', 'creator.id');
        
        $selectFields = [];
        
        foreach ($columns as $column) {
            $selectFields[] = $this->getColumnExpression($column);
        }
        
        if (!empty($selectFields)) {
            $query->select($selectFields);
        }
        
        return $query;
    }

    /**
     * Get SQL expression for a column.
     */
    protected function getColumnExpression(string $column): string
    {
        $columnMap = [
            'visit_id' => 'customers.id as visit_id',
            'registration_date' => 'customers.created_at as registration_date',
            'created_at' => 'customers.created_at',
            'visit_date' => 'customers.visit_date',
            'visit_time' => DB::raw("TIME(customers.visit_date) as visit_time"),
            'project_name' => 'customers.preferred_locality as project_name',
            'unit_tower' => 'customers.preferred_size as unit_tower',
            'customer_name' => 'customers.client_name as customer_name',
            'customer_mobile' => 'customers.client_contact_number as customer_mobile',
            'customer_email' => 'customers.email as customer_email',
            'customer_source' => 'customers.lead_source as customer_source',
            'lead_owner' => DB::raw("CONCAT(COALESCE(owner.username, ''), ' (', COALESCE(owner.role, ''), ')') as lead_owner"),
            'broker_name' => 'brokers.company_name as broker_name',
            'broker_id' => 'customers.broker_id as broker_id',
            'assigned_agent' => 'broker_employees.employee_name as assigned_agent',
            'agent_mobile' => DB::raw("'' as agent_mobile"), // TODO: Add to broker_employees
            'visit_status' => 'customers.status as visit_status',
            'follow_up_required' => DB::raw("CASE WHEN customers.status IN ('follow-up', 'negotiation') THEN 'Yes' ELSE 'No' END as follow_up_required"),
            'visit_result' => 'customers.status as visit_result',
            'booking_id' => DB::raw("CASE WHEN customers.status = 'completed' THEN customers.id ELSE NULL END as booking_id"),
            'created_by_user' => DB::raw("CONCAT(COALESCE(creator.username, ''), ' (', COALESCE(creator.role, ''), ')') as created_by_user"),
            'location_visited' => 'customers.preferred_locality as location_visited',
            'remarks' => 'customers.remark as remarks',
            'photos_count' => DB::raw("CASE WHEN customers.image_path IS NOT NULL THEN 1 ELSE 0 END as photos_count"),
            'lead_age_days' => DB::raw("DATEDIFF(NOW(), customers.created_at) as lead_age_days"),
            'next_follow_up_date' => DB::raw("NULL as next_follow_up_date"), // TODO: Add follow-up date field
            'quoted_rate' => 'customers.client_budget as quoted_rate',
            'discount_offered' => DB::raw("0 as discount_offered"), // TODO: Add discount field
            'booking_amount' => DB::raw("CASE WHEN customers.status = 'completed' THEN customers.client_budget ELSE 0 END as booking_amount"),
        ];
        
        if (isset($columnMap[$column])) {
            return $columnMap[$column];
        }
        
        return "customers.{$column}";
    }

    /**
     * Apply grouping to query.
     */
    protected function applyGrouping($query, array $grouping)
    {
        if (!empty($grouping['group_by'])) {
            $query->groupBy($grouping['group_by']);
        }
        
        return $query;
    }

    /**
     * Apply sorting to query.
     */
    protected function applySorting($query, array $sorting)
    {
        foreach ($sorting as $sort) {
            $field = $sort['field'] ?? null;
            $direction = $sort['direction'] ?? 'asc';
            
            if ($field) {
                $query->orderBy($field, $direction);
            }
        }
        
        return $query;
    }

    /**
     * Export to CSV.
     */
    public function exportToCsv(Report $report, $data, $filename = null)
    {
        $filename = $filename ?? 'report_' . time() . '.csv';
        $path = 'reports/' . $filename;
        
        // Ensure directory exists
        $fullPath = storage_path('app/public/' . $path);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $file = fopen($fullPath, 'w');
        
        // Add BOM for UTF-8
        fputcsv($file, [], ',', '"');
        rewind($file);
        fwrite($file, "\xEF\xBB\xBF");
        
        // Headers
        $headers = [];
        foreach ($report->selected_columns as $column) {
            $columnInfo = Report::getAvailableColumns()[$column] ?? null;
            $headers[] = $columnInfo['label'] ?? $column;
        }
        fputcsv($file, $headers);
        
        // Data rows
        foreach ($data as $row) {
            $values = [];
            foreach ($report->selected_columns as $column) {
                $value = $row->{$column} ?? $row[$column] ?? '';
                
                // Truncate remarks if needed
                if ($column === 'remarks' && !$report->include_full_notes) {
                    $value = substr($value, 0, 200);
                }
                
                $values[] = $value;
            }
            fputcsv($file, $values);
        }
        
        fclose($file);
        
        return 'public/' . $path;
    }

    /**
     * Export to XLSX (Simple CSV format with .xlsx extension for now).
     * TODO: Install phpoffice/phpspreadsheet for proper Excel export
     */
    public function exportToXlsx(Report $report, $data, $filename = null)
    {
        // For now, export as CSV with .xlsx extension
        // User can open in Excel and it will work
        $filename = $filename ?? 'report_' . time() . '.csv';
        $path = 'reports/' . str_replace('.csv', '.xlsx', $filename);
        
        // Use CSV export for now
        $csvPath = $this->exportToCsv($report, $data, $filename);
        
        // Rename to .xlsx (Excel can open CSV)
        $newPath = str_replace('.csv', '.xlsx', $csvPath);
        if (Storage::exists($csvPath)) {
            Storage::move($csvPath, $newPath);
        }
        
        return $newPath;
    }

    /**
     * Export to PDF using DomPDF.
     */
    public function exportToPdf(Report $report, $data, $filename = null)
    {
        $filename = $filename ?? 'report_' . time() . '.pdf';
        $path = 'reports/' . $filename;
        
        // Generate HTML from view
        $html = view('reports.pdf-template', [
            'report' => $report,
            'data' => $data,
        ])->render();
        
        // Generate PDF using DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'landscape'); // Set paper size and orientation
        $pdf->setOption('enable-local-file-access', true);
        
        // Save PDF to storage
        $fullPath = storage_path('app/public/' . $path);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $pdf->save($fullPath);
        
        return 'public/' . $path;
    }
}
