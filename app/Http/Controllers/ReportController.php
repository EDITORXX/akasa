<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportExecution;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display list of reports.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get all reports and filter by access
        $reports = Report::orderBy('is_prebuilt', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($report) use ($user) {
                return $report->canAccess($user);
            });

        return view('reports.index', [
            'reports' => $reports,
        ]);
    }

    /**
     * Show report builder form.
     */
    public function create()
    {
        $availableColumns = Report::getAvailableColumns();
        
        return view('reports.create', [
            'availableColumns' => $availableColumns,
        ]);
    }

    /**
     * Store a new report template.
     */
    public function store(Request $request)
    {
        // Decode JSON strings if they come as strings from form
        $data = $request->all();
        
        // Handle selected_columns - could be JSON string or array
        if (isset($data['selected_columns'])) {
            if (is_string($data['selected_columns'])) {
                $decoded = json_decode($data['selected_columns'], true);
                $data['selected_columns'] = is_array($decoded) ? $decoded : [];
            }
        }
        
        // Handle filters - could be JSON string or array
        if (isset($data['filters'])) {
            if (is_string($data['filters']) && !empty($data['filters'])) {
                $decoded = json_decode($data['filters'], true);
                $data['filters'] = is_array($decoded) ? $decoded : [];
            } elseif (empty($data['filters'])) {
                $data['filters'] = [];
            }
        } else {
            $data['filters'] = [];
        }
        
        // Handle sorting - could be JSON string or array
        if (isset($data['sorting'])) {
            if (is_string($data['sorting']) && !empty($data['sorting'])) {
                $decoded = json_decode($data['sorting'], true);
                $data['sorting'] = is_array($decoded) ? $decoded : [];
            } elseif (empty($data['sorting'])) {
                $data['sorting'] = [];
            }
        } else {
            $data['sorting'] = [];
        }
        
        // Handle grouping - could be JSON string or array
        if (isset($data['grouping'])) {
            if (is_string($data['grouping']) && !empty($data['grouping'])) {
                $decoded = json_decode($data['grouping'], true);
                $data['grouping'] = is_array($decoded) ? $decoded : null;
            } elseif (empty($data['grouping'])) {
                $data['grouping'] = null;
            }
        }
        
        // Handle aggregations - could be JSON string or array
        if (isset($data['aggregations'])) {
            if (is_string($data['aggregations']) && !empty($data['aggregations'])) {
                $decoded = json_decode($data['aggregations'], true);
                $data['aggregations'] = is_array($decoded) ? $decoded : null;
            } elseif (empty($data['aggregations'])) {
                $data['aggregations'] = null;
            }
        }
        
        // Handle shared_with_roles - could be JSON string or array
        if (isset($data['shared_with_roles'])) {
            if (is_string($data['shared_with_roles']) && !empty($data['shared_with_roles'])) {
                $decoded = json_decode($data['shared_with_roles'], true);
                $data['shared_with_roles'] = is_array($decoded) ? $decoded : [];
            } elseif (empty($data['shared_with_roles'])) {
                $data['shared_with_roles'] = [];
            }
        }

        // Create new request with decoded data for validation
        $request->merge($data);

        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'selected_columns' => 'required|array|min:1',
            'selected_columns.*' => 'string',
            'filters' => 'nullable|array',
            'grouping' => 'nullable|array',
            'aggregations' => 'nullable|array',
            'sorting' => 'nullable|array',
            'visibility' => 'required|in:private,team,global',
            'shared_with_roles' => 'nullable|array',
            'default_format' => 'required|in:csv,xlsx,pdf,print',
            'include_photos' => 'boolean',
            'include_full_notes' => 'boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['is_prebuilt'] = false;

        $report = Report::create($validated);

        return redirect()->route('reports.index')
            ->with('success', 'Report template created successfully.');
    }

    /**
     * Show report builder for editing.
     */
    public function edit($id)
    {
        $report = Report::findOrFail($id);
        $user = auth()->user();

        if (!$report->canAccess($user)) {
            abort(403, 'You do not have permission to edit this report.');
        }

        // Ensure array fields are always arrays (not null or strings)
        if (is_string($report->selected_columns) || is_null($report->selected_columns)) {
            $report->selected_columns = is_string($report->selected_columns) 
                ? json_decode($report->selected_columns, true) ?? [] 
                : [];
        }
        
        if (is_string($report->filters) || is_null($report->filters)) {
            $report->filters = is_string($report->filters) 
                ? json_decode($report->filters, true) ?? [] 
                : [];
        }
        
        if (is_string($report->sorting) || is_null($report->sorting)) {
            $report->sorting = is_string($report->sorting) 
                ? json_decode($report->sorting, true) ?? [] 
                : [];
        }

        $availableColumns = Report::getAvailableColumns();

        return view('reports.edit', [
            'report' => $report,
            'availableColumns' => $availableColumns,
        ]);
    }

    /**
     * Update report template.
     */
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $user = auth()->user();

        if (!$report->canAccess($user) || ($report->is_prebuilt && !$user->isAdmin())) {
            abort(403, 'You do not have permission to update this report.');
        }

        // Decode JSON strings if they come as strings from form
        $data = $request->all();
        
        // Handle selected_columns - could be JSON string or array
        if (isset($data['selected_columns'])) {
            if (is_string($data['selected_columns'])) {
                $decoded = json_decode($data['selected_columns'], true);
                $data['selected_columns'] = is_array($decoded) ? $decoded : [];
            }
        }
        
        // Handle filters - could be JSON string or array
        if (isset($data['filters'])) {
            if (is_string($data['filters']) && !empty($data['filters'])) {
                $decoded = json_decode($data['filters'], true);
                $data['filters'] = is_array($decoded) ? $decoded : [];
            } elseif (empty($data['filters'])) {
                $data['filters'] = [];
            }
        } else {
            $data['filters'] = [];
        }
        
        // Handle sorting - could be JSON string or array
        if (isset($data['sorting'])) {
            if (is_string($data['sorting']) && !empty($data['sorting'])) {
                $decoded = json_decode($data['sorting'], true);
                $data['sorting'] = is_array($decoded) ? $decoded : [];
            } elseif (empty($data['sorting'])) {
                $data['sorting'] = [];
            }
        } else {
            $data['sorting'] = [];
        }
        
        // Handle grouping - could be JSON string or array
        if (isset($data['grouping'])) {
            if (is_string($data['grouping']) && !empty($data['grouping'])) {
                $decoded = json_decode($data['grouping'], true);
                $data['grouping'] = is_array($decoded) ? $decoded : null;
            } elseif (empty($data['grouping'])) {
                $data['grouping'] = null;
            }
        }
        
        // Handle aggregations - could be JSON string or array
        if (isset($data['aggregations'])) {
            if (is_string($data['aggregations']) && !empty($data['aggregations'])) {
                $decoded = json_decode($data['aggregations'], true);
                $data['aggregations'] = is_array($decoded) ? $decoded : null;
            } elseif (empty($data['aggregations'])) {
                $data['aggregations'] = null;
            }
        }
        
        // Handle shared_with_roles - could be JSON string or array
        if (isset($data['shared_with_roles'])) {
            if (is_string($data['shared_with_roles']) && !empty($data['shared_with_roles'])) {
                $decoded = json_decode($data['shared_with_roles'], true);
                $data['shared_with_roles'] = is_array($decoded) ? $decoded : [];
            } elseif (empty($data['shared_with_roles'])) {
                $data['shared_with_roles'] = [];
            }
        }

        // Create new request with decoded data for validation
        $request->merge($data);

        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'selected_columns' => 'required|array|min:1',
            'selected_columns.*' => 'string',
            'filters' => 'nullable|array',
            'grouping' => 'nullable|array',
            'aggregations' => 'nullable|array',
            'sorting' => 'nullable|array',
            'visibility' => 'required|in:private,team,global',
            'shared_with_roles' => 'nullable|array',
            'default_format' => 'required|in:csv,xlsx,pdf,print',
            'include_photos' => 'boolean',
            'include_full_notes' => 'boolean',
        ]);

        $report->update($validated);

        return redirect()->route('reports.index')
            ->with('success', 'Report template updated successfully.');
    }

    /**
     * Run/Execute a report.
     */
    public function run(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $user = auth()->user();

        if (!$report->canAccess($user)) {
            abort(403, 'You do not have permission to run this report.');
        }

        $format = $request->get('format', $report->default_format);
        $additionalFilters = $request->get('filters', []);

        // Create execution record
        $execution = ReportExecution::create([
            'report_id' => $report->id,
            'executed_by' => $user->id,
            'filters_used' => $additionalFilters,
            'format' => $format,
            'status' => 'processing',
        ]);

        try {
            // Generate data
            $data = $this->reportService->generateReportData($report, $additionalFilters);
            
            // Export based on format
            $filePath = null;
            switch ($format) {
                case 'csv':
                    $filePath = $this->reportService->exportToCsv($report, $data);
                    break;
                case 'xlsx':
                    $filePath = $this->reportService->exportToXlsx($report, $data);
                    break;
                case 'pdf':
                    $filePath = $this->reportService->exportToPdf($report, $data);
                    break;
                case 'print':
                    return view('reports.print', [
                        'report' => $report,
                        'data' => $data,
                    ]);
            }

            // Update execution
            $execution->update([
                'status' => 'completed',
                'file_path' => $filePath,
                'record_count' => $data->count(),
                'completed_at' => now(),
            ]);

            // Update report last run
            $report->update(['last_run_at' => now()]);

            // Download file
            if ($filePath) {
                $extension = pathinfo($filePath, PATHINFO_EXTENSION);
                if (empty($extension)) {
                    $extension = $format === 'xlsx' ? 'xlsx' : ($format === 'pdf' ? 'pdf' : 'csv');
                }
                
                // Ensure correct extension for PDF
                if ($format === 'pdf' && $extension !== 'pdf') {
                    $extension = 'pdf';
                }
                
                $downloadName = $report->template_name . '.' . $extension;
                
                if (Storage::exists($filePath)) {
                    return Storage::download($filePath, $downloadName);
                } else {
                    return back()->withErrors(['error' => 'File not found after generation']);
                }
            }

        } catch (\Exception $e) {
            $execution->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Failed to generate report: ' . $e->getMessage()]);
        }
    }

    /**
     * Preview report (first 10 rows).
     */
    public function preview($id)
    {
        $report = Report::findOrFail($id);
        $user = auth()->user();

        if (!$report->canAccess($user)) {
            abort(403, 'You do not have permission to preview this report.');
        }

        $data = $this->reportService->generateReportData($report);
        $previewData = $data->take(10);

        return response()->json([
            'columns' => $report->selected_columns,
            'data' => $previewData,
            'total_count' => $data->count(),
        ]);
    }

    /**
     * Delete report template.
     */
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $user = auth()->user();

        if (!$report->canAccess($user) || ($report->is_prebuilt && !$user->isAdmin())) {
            abort(403, 'You do not have permission to delete this report.');
        }

        $report->delete();

        return redirect()->route('reports.index')
            ->with('success', 'Report template deleted successfully.');
    }
}
