<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\FormConfiguration;
use App\Models\EmailAutomation;
use App\Models\DashboardWidget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Import/Export Controller for Support Users
 * 
 * Allows support users to import/export configurations:
 * - Form Configurations
 * - Email Automations
 * - Dashboard Widgets
 */
class ImportExportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'support.access']);
        
        // Check if user has access to import/export module
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->isAdmin() && $user->role !== 'support') {
                abort(403, 'Access denied.');
            }
            return $next($request);
        });
    }

    /**
     * Display import/export page.
     */
    public function index()
    {
        return view('support.import-export.index');
    }

    /**
     * Export Form Configurations.
     */
    public function exportForms(Request $request)
    {
        $formType = $request->input('form_type', 'all');
        
        $query = FormConfiguration::query();
        if ($formType !== 'all') {
            $query->where('form_type', $formType);
        }
        
        $forms = $query->get()->toArray();
        
        $data = [
            'export_type' => 'form_configurations',
            'export_date' => now()->toDateTimeString(),
            'form_type' => $formType,
            'data' => $forms,
        ];
        
        $filename = 'form_configurations_' . ($formType === 'all' ? 'all' : $formType) . '_' . time() . '.json';
        
        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Type', 'application/json');
    }

    /**
     * Import Form Configurations.
     */
    public function importForms(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:json|max:10240',
            'mode' => 'required|in:replace,merge',
        ]);

        try {
            $file = $request->file('file');
            $content = file_get_contents($file->getRealPath());
            $data = json_decode($content, true);

            if (!$data || !isset($data['export_type']) || $data['export_type'] !== 'form_configurations') {
                return back()->withErrors(['error' => 'Invalid file format. Please upload a valid form configuration export file.']);
            }

            DB::beginTransaction();

            if ($request->mode === 'replace') {
                // Delete existing forms of the same type
                if (isset($data['form_type']) && $data['form_type'] !== 'all') {
                    FormConfiguration::where('form_type', $data['form_type'])->delete();
                } else {
                    // If importing all forms, replace all
                    FormConfiguration::truncate();
                }
            }

            // Import forms
            $imported = 0;
            foreach ($data['data'] as $formData) {
                // Remove id and timestamps to avoid conflicts
                unset($formData['id']);
                unset($formData['created_at']);
                unset($formData['updated_at']);

                FormConfiguration::updateOrCreate(
                    [
                        'form_type' => $formData['form_type'],
                        'field_key' => $formData['field_key'],
                    ],
                    $formData
                );
                $imported++;
            }

            DB::commit();

            // Log activity
            $activityLogService = app(\App\Services\ActivityLogService::class);
            $activityLogService->log(
                'import_forms',
                "Imported {$imported} form configurations (Mode: {$request->mode})",
                'FormConfiguration',
                null,
                null,
                null,
                ['imported_count' => $imported, 'mode' => $request->mode, 'form_type' => $data['form_type'] ?? 'all']
            );

            return back()->with('success', "Successfully imported {$imported} form configuration(s).");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to import: ' . $e->getMessage()]);
        }
    }

    /**
     * Export Email Automations.
     */
    public function exportAutomations(Request $request)
    {
        $automations = EmailAutomation::with('emailTemplate')->get()->map(function ($automation) {
            $data = $automation->toArray();
            // Include template key/name for reference
            $data['template_name'] = $automation->emailTemplate->name ?? null;
            return $data;
        })->toArray();

        $data = [
            'export_type' => 'email_automations',
            'export_date' => now()->toDateTimeString(),
            'data' => $automations,
        ];

        $filename = 'email_automations_' . time() . '.json';

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Type', 'application/json');
    }

    /**
     * Import Email Automations.
     */
    public function importAutomations(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:json|max:10240',
            'mode' => 'required|in:replace,merge',
        ]);

        try {
            $file = $request->file('file');
            $content = file_get_contents($file->getRealPath());
            $data = json_decode($content, true);

            if (!$data || !isset($data['export_type']) || $data['export_type'] !== 'email_automations') {
                return back()->withErrors(['error' => 'Invalid file format. Please upload a valid email automation export file.']);
            }

            DB::beginTransaction();

            if ($request->mode === 'replace') {
                // Delete non-system automations only
                EmailAutomation::where('is_system_automation', false)->delete();
            }

            // Import automations
            $imported = 0;
            foreach ($data['data'] as $automationData) {
                // Remove id and timestamps
                unset($automationData['id']);
                unset($automationData['created_at']);
                unset($automationData['updated_at']);
                unset($automationData['template_name']); // Reference only

                // Check if email_template_id exists
                if (!isset($automationData['email_template_id']) || 
                    !\App\Models\EmailTemplate::where('id', $automationData['email_template_id'])->exists()) {
                    continue; // Skip if template doesn't exist
                }

                EmailAutomation::updateOrCreate(
                    ['automation_key' => $automationData['automation_key']],
                    $automationData
                );
                $imported++;
            }

            DB::commit();

            // Log activity
            $activityLogService = app(\App\Services\ActivityLogService::class);
            $activityLogService->log(
                'import_automations',
                "Imported {$imported} email automations (Mode: {$request->mode})",
                'EmailAutomation',
                null,
                null,
                null,
                ['imported_count' => $imported, 'mode' => $request->mode]
            );

            return back()->with('success', "Successfully imported {$imported} email automation(s).");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to import: ' . $e->getMessage()]);
        }
    }

    /**
     * Export Dashboard Widgets.
     */
    public function exportWidgets(Request $request)
    {
        $widgets = DashboardWidget::all()->toArray();

        $data = [
            'export_type' => 'dashboard_widgets',
            'export_date' => now()->toDateTimeString(),
            'data' => $widgets,
        ];

        $filename = 'dashboard_widgets_' . time() . '.json';

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Type', 'application/json');
    }

    /**
     * Import Dashboard Widgets.
     */
    public function importWidgets(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:json|max:10240',
            'mode' => 'required|in:replace,merge',
        ]);

        try {
            $file = $request->file('file');
            $content = file_get_contents($file->getRealPath());
            $data = json_decode($content, true);

            if (!$data || !isset($data['export_type']) || $data['export_type'] !== 'dashboard_widgets') {
                return back()->withErrors(['error' => 'Invalid file format. Please upload a valid dashboard widget export file.']);
            }

            DB::beginTransaction();

            if ($request->mode === 'replace') {
                DashboardWidget::truncate();
            }

            // Import widgets
            $imported = 0;
            foreach ($data['data'] as $widgetData) {
                // Remove id and timestamps
                unset($widgetData['id']);
                unset($widgetData['created_at']);
                unset($widgetData['updated_at']);

                DashboardWidget::updateOrCreate(
                    [
                        'widget_key' => $widgetData['widget_key'] ?? 'widget_' . time() . '_' . $imported,
                    ],
                    $widgetData
                );
                $imported++;
            }

            DB::commit();

            // Log activity
            $activityLogService = app(\App\Services\ActivityLogService::class);
            $activityLogService->log(
                'import_widgets',
                "Imported {$imported} dashboard widgets (Mode: {$request->mode})",
                'DashboardWidget',
                null,
                null,
                null,
                ['imported_count' => $imported, 'mode' => $request->mode]
            );

            return back()->with('success', "Successfully imported {$imported} dashboard widget(s).");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to import: ' . $e->getMessage()]);
        }
    }
}

