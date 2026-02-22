<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailAutomation;
use App\Models\EmailTemplate;
use App\Services\EmailAutomationService;
use Illuminate\Http\Request;

class EmailAutomationController extends Controller
{
    protected $automationService;

    public function __construct(EmailAutomationService $automationService)
    {
        $this->automationService = $automationService;
    }

    /**
     * Display list of email automations.
     */
    public function index()
    {
        $automations = EmailAutomation::with('emailTemplate')
            ->orderBy('is_system_automation', 'desc')
            ->orderBy('automation_name')
            ->get();
        
        return view('admin.email-automations.index', compact('automations'));
    }

    /**
     * Show form for creating new automation.
     */
    public function create()
    {
        $templates = EmailTemplate::orderBy('template_name')->get();
        return view('admin.email-automations.create', compact('templates'));
    }

    /**
     * Store new automation.
     */
    public function store(Request $request)
    {
        $request->validate([
            'automation_key' => 'required|string|unique:email_automations|max:255',
            'automation_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trigger_type' => 'required|in:broker_registered,broker_verified,broker_rejected,site_visit_created,customer_lock_in_reminder,customer_won,customer_lost,rate_revision_broker,rate_revision_customer_alert,custom',
            'email_template_id' => 'required|exists:email_templates,id',
            'recipients' => 'nullable|array',
            'recipients.*' => 'string|in:admin,broker,customer',
            'custom_recipients' => 'nullable|array',
            'custom_recipients.*' => 'email',
            'is_enabled' => 'boolean',
            'priority' => 'integer|min:0',
        ]);

        EmailAutomation::create([
            'automation_key' => $request->automation_key,
            'automation_name' => $request->automation_name,
            'description' => $request->description,
            'trigger_type' => $request->trigger_type,
            'email_template_id' => $request->email_template_id,
            'recipients' => $request->recipients ?? [],
            'custom_recipients' => $request->custom_recipients ?? [],
            'is_enabled' => $request->has('is_enabled') ? $request->is_enabled : true,
            'is_system_automation' => false,
            'priority' => $request->priority ?? 0,
        ]);

        return redirect()->route('admin.email-automations.index')
            ->with('success', 'Email automation created successfully.');
    }

    /**
     * Show form for editing automation.
     */
    public function edit($id)
    {
        $automation = EmailAutomation::findOrFail($id);
        $templates = EmailTemplate::orderBy('template_name')->get();
        
        return view('admin.email-automations.edit', compact('automation', 'templates'));
    }

    /**
     * Update automation.
     */
    public function update(Request $request, $id)
    {
        $automation = EmailAutomation::findOrFail($id);
        
        // System automations can't change key or trigger_type
        $rules = [
            'automation_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'email_template_id' => 'required|exists:email_templates,id',
            'recipients' => 'nullable|array',
            'recipients.*' => 'string|in:admin,broker,customer',
            'custom_recipients' => 'nullable|array',
            'custom_recipients.*' => 'email',
            'is_enabled' => 'boolean',
            'priority' => 'integer|min:0',
        ];

        if (!$automation->is_system_automation) {
            $rules['automation_key'] = 'required|string|max:255|unique:email_automations,automation_key,' . $id;
            $rules['trigger_type'] = 'required|in:broker_registered,broker_verified,broker_rejected,site_visit_created,customer_lock_in_reminder,customer_won,customer_lost,rate_revision_broker,rate_revision_customer_alert,custom';
        }

        $request->validate($rules);

        $data = [
            'automation_name' => $request->automation_name,
            'description' => $request->description,
            'email_template_id' => $request->email_template_id,
            'recipients' => $request->recipients ?? [],
            'custom_recipients' => $request->custom_recipients ?? [],
            'is_enabled' => $request->has('is_enabled') ? $request->is_enabled : $automation->is_enabled,
            'priority' => $request->priority ?? $automation->priority,
        ];

        if (!$automation->is_system_automation) {
            $data['automation_key'] = $request->automation_key;
            $data['trigger_type'] = $request->trigger_type;
        }

        $automation->update($data);

        return redirect()->route('admin.email-automations.index')
            ->with('success', 'Email automation updated successfully.');
    }

    /**
     * Toggle automation enabled/disabled.
     */
    public function toggle($id)
    {
        $automation = EmailAutomation::findOrFail($id);
        $automation->is_enabled = !$automation->is_enabled;
        $automation->save();

        return back()->with('success', 'Automation ' . ($automation->is_enabled ? 'enabled' : 'disabled') . ' successfully.');
    }

    /**
     * Duplicate automation.
     */
    public function duplicate($id)
    {
        $automation = EmailAutomation::findOrFail($id);
        
        $newAutomation = $automation->replicate();
        $newAutomation->automation_key = $automation->automation_key . '_copy_' . time();
        $newAutomation->automation_name = $automation->automation_name . ' (Copy)';
        $newAutomation->is_system_automation = false;
        $newAutomation->save();

        return redirect()->route('admin.email-automations.edit', $newAutomation->id)
            ->with('success', 'Automation duplicated successfully. Please update the details.');
    }

    /**
     * Preview automation email.
     */
    public function preview($id)
    {
        $automation = EmailAutomation::with('emailTemplate')->findOrFail($id);
        $template = $automation->emailTemplate;
    // Check if template exists
    if (!$template) {
        return redirect()->route('admin.email-automations.index')
            ->withErrors(['error' => 'Email template not found for this automation. Please assign a template first.']);
    }
    
        
        // Sample variables for preview
        $sampleVariables = [
            'broker_name' => 'Sample Channel Partner Name',
            'broker_email' => 'sample@broker.com',
            'broker_phone' => '1234567890',
            'customer_name' => 'Sample Customer Name',
            'customer_phone' => '0987654321',
            'company_name' => config('app.name', 'Akasa Group'),
            'current_date' => now()->format('Y-m-d'),
            'visit_date' => now()->format('Y-m-d'),
            'site_location' => 'Sample Location',
            'lock_in_end_date' => now()->addDays(3)->format('Y-m-d'),
            'rejection_reason' => 'Sample rejection reason',
            'date' => now()->format('Y-m-d'),
        'project_name' => 'Sample Project',
        'date_time' => now()->format('Y-m-d H:i'),
        'agent_name' => 'Sample Agent',
        'agent_phone' => '9876543210',
        'username' => 'sample_user',
        'phone_number' => '1234567890',
        'pin' => '1234',
        'lockin_date' => now()->addDays(3)->format('Y-m-d'),
        'name' => 'Sample Name',
        'custom_message' => 'This is a sample message',
        'custom_title' => 'Sample Title',

        ];

    try {
        $content = $template->replaceVariables($sampleVariables);
    } catch (\Exception $e) {
        return redirect()->route('admin.email-automations.index')
            ->withErrors(['error' => 'Error generating preview: ' . $e->getMessage()]);
    }

        return view('admin.email-automations.preview', [
            'automation' => $automation,
            'template' => $template,
            'content' => $content,
        ]);
    }

    /**
     * Delete automation.
     */
    public function destroy($id)
    {
        $automation = EmailAutomation::findOrFail($id);
        
        if ($automation->is_system_automation) {
            return back()->withErrors(['error' => 'System automations cannot be deleted.']);
        }

        $automation->delete();

        return back()->with('success', 'Automation deleted successfully.');
    }
}

