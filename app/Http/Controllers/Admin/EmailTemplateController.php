<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmailTemplateController extends Controller
{
    /**
     * Display list of email templates.
     */
    public function index()
    {
        $templates = EmailTemplate::orderBy('is_system_template', 'desc')
            ->orderBy('template_name')
            ->get();
        
        return view('admin.email-templates.index', compact('templates'));
    }

    /**
     * Show form for creating new template.
     */
    public function create()
    {
        return view('admin.email-templates.create', [
            'template' => new EmailTemplate(),
        ]);
    }

    /**
     * Store new template.
     */
    public function store(Request $request)
    {
        $request->validate([
            'template_key' => 'required|string|unique:email_templates|max:255',
            'template_name' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'body' => 'required|string',
            'header_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'footer_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'footer_text' => 'nullable|string',
            'variables' => 'nullable|array',
        ]);

        $data = $request->all();

        // Handle header image upload
        if ($request->hasFile('header_image')) {
            $data['header_image'] = $request->file('header_image')->store('email-templates/headers', 'public');
        }

        // Handle footer image upload
        if ($request->hasFile('footer_image')) {
            $data['footer_image'] = $request->file('footer_image')->store('email-templates/footers', 'public');
        }

        $data['is_system_template'] = false;

        EmailTemplate::create($data);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template created successfully.');
    }

    /**
     * Show form for editing template.
     */
    public function edit($id)
    {
        $template = EmailTemplate::findOrFail($id);
        return view('admin.email-templates.edit', compact('template'));
    }

    /**
     * Update template.
     */
    public function update(Request $request, $id)
    {
        $template = EmailTemplate::findOrFail($id);
        
        // System templates can't change key
        $rules = [
            'template_name' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'body' => 'required|string',
            'header_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'footer_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'footer_text' => 'nullable|string',
            'variables' => 'nullable|array',
        ];

        if (!$template->is_system_template) {
            $rules['template_key'] = 'required|string|max:255|unique:email_templates,template_key,' . $id;
        }

        $request->validate($rules);

        $data = $request->except(['template_key', 'header_image', 'footer_image']);

        // Handle header image upload
        if ($request->hasFile('header_image')) {
            // Delete old header image
            if ($template->header_image) {
                Storage::disk('public')->delete($template->header_image);
            }
            $data['header_image'] = $request->file('header_image')->store('email-templates/headers', 'public');
        }

        // Handle footer image upload
        if ($request->hasFile('footer_image')) {
            // Delete old footer image
            if ($template->footer_image) {
                Storage::disk('public')->delete($template->footer_image);
            }
            $data['footer_image'] = $request->file('footer_image')->store('email-templates/footers', 'public');
        }

        // Allow key change only for non-system templates
        if (!$template->is_system_template) {
            $data['template_key'] = $request->template_key;
        }

        $template->update($data);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template updated successfully.');
    }

    /**
     * Preview template.
     */
    public function preview($id)
    {
        $template = EmailTemplate::findOrFail($id);
        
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
        ];

        $content = $template->replaceVariables($sampleVariables);

        return view('admin.email-templates.preview', [
            'template' => $template,
            'content' => $content,
        ]);
    }

    /**
     * Delete template.
     */
    public function destroy($id)
    {
        $template = EmailTemplate::findOrFail($id);
        
        if ($template->is_system_template) {
            return back()->withErrors(['error' => 'System templates cannot be deleted.']);
        }

        // Delete images
        if ($template->header_image) {
            Storage::disk('public')->delete($template->header_image);
        }
        if ($template->footer_image) {
            Storage::disk('public')->delete($template->footer_image);
        }

        $template->delete();

        return back()->with('success', 'Template deleted successfully.');
    }
}

