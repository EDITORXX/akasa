<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormConfigurationController extends Controller
{
    /**
     * Display form configuration management page.
     */
    public function index()
    {
        // Check if forms exist, if not initialize them
        $this->ensureFormsExist();
        
        // Get all form types
        $allFormTypes = FormConfiguration::distinct()->pluck('form_type')->toArray();
        
        // Get forms grouped by form_type
        $forms = [];
        foreach ($allFormTypes as $formType) {
            $forms[$formType] = FormConfiguration::where('form_type', $formType)
                ->orderBy('display_order')
                ->get()
                ->groupBy('section');
        }
        
        // For backward compatibility, also get customer and broker forms separately
        $customerForm = FormConfiguration::where('form_type', 'customer_registration')
            ->orderBy('display_order')
            ->get()
            ->groupBy('section');
            
        $brokerForm = FormConfiguration::where('form_type', 'broker_registration')
            ->orderBy('display_order')
            ->get()
            ->groupBy('section');

        return view('admin.form-configuration.index', [
            'customerForm' => $customerForm,
            'brokerForm' => $brokerForm,
            'allForms' => $forms,
            'allFormTypes' => $allFormTypes,
        ]);
    }

    /**
     * Ensure that default forms exist in the database.
     * If forms are empty, initialize them from the seeder.
     */
    protected function ensureFormsExist()
    {
        // Check if customer form has any fields
        $customerFormExists = FormConfiguration::where('form_type', 'customer_registration')->exists();
        
        // Check if broker form has any fields
        $brokerFormExists = FormConfiguration::where('form_type', 'broker_registration')->exists();
        
        // If forms don't exist, initialize them using updateOrCreate to prevent duplicates
        if (!$customerFormExists || !$brokerFormExists) {
            $this->initializeForms();
        }
    }

    /**
     * Initialize default forms if they don't exist.
     * Uses updateOrCreate to prevent duplicates.
     */
    protected function initializeForms()
    {
        // Customer Registration Form Fields
        $customerFields = [
            ['form_type' => 'customer_registration', 'field_key' => 'registration_type', 'field_label' => 'Lead Type / Source', 'field_type' => 'select', 'is_required' => true, 'is_visible' => true, 'display_order' => 1, 'section' => 'Company/Individual Selection', 'options' => [['value' => 'direct_visit', 'label' => 'Direct Visit'], ['value' => 'associate_firm', 'label' => 'Associate Firm'], ['value' => 'individual', 'label' => 'Individual']]],
            ['form_type' => 'customer_registration', 'field_key' => 'broker_id', 'field_label' => 'Select Firm/Individual', 'field_type' => 'select', 'is_required' => false, 'is_visible' => true, 'display_order' => 2, 'section' => 'Company/Individual Selection', 'placeholder' => 'Select'],
            ['form_type' => 'customer_registration', 'field_key' => 'employee_id', 'field_label' => 'Select Employee', 'field_type' => 'select', 'is_required' => false, 'is_visible' => true, 'display_order' => 3, 'section' => 'Company/Individual Selection', 'placeholder' => 'Select Employee'],
            ['form_type' => 'customer_registration', 'field_key' => 'client_name', 'field_label' => 'Client Name', 'field_type' => 'text', 'is_required' => true, 'is_visible' => true, 'display_order' => 10, 'section' => 'Customer Details', 'placeholder' => 'Enter client name'],
            ['form_type' => 'customer_registration', 'field_key' => 'client_contact_number', 'field_label' => 'Client Contact Number', 'field_type' => 'tel', 'is_required' => true, 'is_visible' => true, 'display_order' => 11, 'section' => 'Customer Details', 'placeholder' => 'Enter contact number'],
            ['form_type' => 'customer_registration', 'field_key' => 'occupation', 'field_label' => 'Occupation', 'field_type' => 'text', 'is_required' => false, 'is_visible' => true, 'display_order' => 12, 'section' => 'Customer Details', 'placeholder' => 'Enter occupation'],
            ['form_type' => 'customer_registration', 'field_key' => 'current_living_city', 'field_label' => 'Current Living City', 'field_type' => 'text', 'is_required' => false, 'is_visible' => true, 'display_order' => 13, 'section' => 'Customer Details', 'placeholder' => 'Enter city'],
            ['form_type' => 'customer_registration', 'field_key' => 'visit_date', 'field_label' => 'Visit Date', 'field_type' => 'date', 'is_required' => false, 'is_visible' => true, 'display_order' => 14, 'section' => 'Customer Details', 'default_value' => \Carbon\Carbon::now('Asia/Kolkata')->format('Y-m-d')],
            ['form_type' => 'customer_registration', 'field_key' => 'preferred_size', 'field_label' => 'Preferred Size', 'field_type' => 'text', 'is_required' => false, 'is_visible' => true, 'display_order' => 15, 'section' => 'Customer Details', 'placeholder' => 'e.g., 2BHK, 3BHK, Villa'],
            ['form_type' => 'customer_registration', 'field_key' => 'client_budget', 'field_label' => 'Client Budget', 'field_type' => 'number', 'is_required' => false, 'is_visible' => true, 'display_order' => 16, 'section' => 'Customer Details', 'placeholder' => 'Enter amount'],
            ['form_type' => 'customer_registration', 'field_key' => 'budget_currency', 'field_label' => 'Budget Currency', 'field_type' => 'select', 'is_required' => false, 'is_visible' => true, 'display_order' => 17, 'section' => 'Customer Details', 'options' => [['value' => 'lakhs', 'label' => 'Lakhs'], ['value' => 'cr', 'label' => 'CR']], 'default_value' => 'lakhs'],
            ['form_type' => 'customer_registration', 'field_key' => 'finalize_time_period', 'field_label' => 'Finalize Time Period', 'field_type' => 'select', 'is_required' => false, 'is_visible' => true, 'display_order' => 18, 'section' => 'Customer Details', 'options' => [['value' => '1 month', 'label' => '1 Month'], ['value' => '3 months', 'label' => '3 Months'], ['value' => '6 months', 'label' => '6 Months'], ['value' => '1 year', 'label' => '1 Year']]],
            ['form_type' => 'customer_registration', 'field_key' => 'purpose', 'field_label' => 'Purpose', 'field_type' => 'select', 'is_required' => false, 'is_visible' => true, 'display_order' => 19, 'section' => 'Customer Details', 'options' => [['value' => 'Investments', 'label' => 'Investments'], ['value' => 'End Use', 'label' => 'End Use']]],
            ['form_type' => 'customer_registration', 'field_key' => 'image', 'field_label' => 'Image Upload', 'field_type' => 'file', 'is_required' => true, 'is_visible' => true, 'display_order' => 20, 'section' => 'Customer Details'],
            ['form_type' => 'customer_registration', 'field_key' => 'remark', 'field_label' => 'Remark', 'field_type' => 'textarea', 'is_required' => false, 'is_visible' => true, 'display_order' => 21, 'section' => 'Customer Details', 'placeholder' => 'Additional notes or remarks'],
        ];

        // Broker Registration Form Fields
        $brokerFields = [
            ['form_type' => 'broker_registration', 'field_key' => 'registration_type', 'field_label' => 'Registration Type', 'field_type' => 'select', 'is_required' => true, 'is_visible' => true, 'display_order' => 1, 'section' => 'Basic Information', 'options' => [['value' => 'firm', 'label' => 'Firm'], ['value' => 'individual', 'label' => 'Individual']]],
            ['form_type' => 'broker_registration', 'field_key' => 'company_name', 'field_label' => 'Company Name', 'field_type' => 'text', 'is_required' => true, 'is_visible' => true, 'display_order' => 2, 'section' => 'Basic Information', 'placeholder' => 'Enter company name'],
            ['form_type' => 'broker_registration', 'field_key' => 'address', 'field_label' => 'Address', 'field_type' => 'textarea', 'is_required' => true, 'is_visible' => true, 'display_order' => 3, 'section' => 'Basic Information', 'placeholder' => 'Enter full address'],
            ['form_type' => 'broker_registration', 'field_key' => 'contact_number', 'field_label' => 'Contact Number', 'field_type' => 'tel', 'is_required' => true, 'is_visible' => true, 'display_order' => 4, 'section' => 'Basic Information', 'placeholder' => 'Enter contact number'],
            ['form_type' => 'broker_registration', 'field_key' => 'email', 'field_label' => 'Email', 'field_type' => 'email', 'is_required' => false, 'is_visible' => true, 'display_order' => 5, 'section' => 'Basic Information', 'placeholder' => 'Enter email address'],
            ['form_type' => 'broker_registration', 'field_key' => 'gst', 'field_label' => 'GST Number', 'field_type' => 'text', 'is_required' => false, 'is_visible' => true, 'display_order' => 6, 'section' => 'Basic Information', 'placeholder' => 'Enter GST number'],
            ['form_type' => 'broker_registration', 'field_key' => 'rera_reg_no', 'field_label' => 'RERA Registration Number', 'field_type' => 'text', 'is_required' => false, 'is_visible' => true, 'display_order' => 7, 'section' => 'Basic Information', 'placeholder' => 'Enter RERA registration number'],
            ['form_type' => 'broker_registration', 'field_key' => 'account_details', 'field_label' => 'Account Details', 'field_type' => 'textarea', 'is_required' => false, 'is_visible' => true, 'display_order' => 8, 'section' => 'Basic Information', 'placeholder' => 'Enter bank account details'],
            ['form_type' => 'broker_registration', 'field_key' => 'username', 'field_label' => 'Username', 'field_type' => 'text', 'is_required' => true, 'is_visible' => true, 'display_order' => 9, 'section' => 'Login Credentials', 'placeholder' => 'Choose a username'],
            ['form_type' => 'broker_registration', 'field_key' => 'phone_number', 'field_label' => 'Phone Number', 'field_type' => 'tel', 'is_required' => true, 'is_visible' => true, 'display_order' => 10, 'section' => 'Login Credentials', 'placeholder' => 'Enter phone number'],
            ['form_type' => 'broker_registration', 'field_key' => 'pin', 'field_label' => 'PIN', 'field_type' => 'text', 'is_required' => true, 'is_visible' => true, 'display_order' => 11, 'section' => 'Login Credentials', 'placeholder' => 'Enter 4-digit PIN'],
        ];

        // Insert customer fields using updateOrCreate to prevent duplicates
        foreach ($customerFields as $field) {
            FormConfiguration::updateOrCreate(
                [
                    'form_type' => $field['form_type'],
                    'field_key' => $field['field_key']
                ],
                $field
            );
        }

        // Insert broker fields using updateOrCreate to prevent duplicates
        foreach ($brokerFields as $field) {
            FormConfiguration::updateOrCreate(
                [
                    'form_type' => $field['form_type'],
                    'field_key' => $field['field_key']
                ],
                $field
            );
        }
    }

    /**
     * Store a new form field.
     */
    public function store(Request $request)
    {
        $request->validate([
            'form_type' => 'required|in:customer_registration,broker_registration',
            'field_key' => 'required|string|max:255',
            'field_label' => 'required|string|max:255',
            'field_type' => 'required|string|max:50',
            'is_required' => 'boolean',
            'is_visible' => 'boolean',
            'display_order' => 'integer',
            'placeholder' => 'nullable|string',
            'help_text' => 'nullable|string',
            'options' => 'nullable|array',
            'section' => 'nullable|string|max:255',
            'default_value' => 'nullable|string',
            'min_value' => 'nullable|numeric',
            'max_value' => 'nullable|numeric',
            'step_value' => 'nullable|numeric',
            'accept_file_types' => 'nullable|string',
            'max_file_size' => 'nullable|integer',
            'allow_multiple' => 'boolean',
            'component_config' => 'nullable|array',
            'icon' => 'nullable|string|max:100',
            'conditional_logic' => 'nullable|array',
        ]);

        // Check if field already exists
        $existing = FormConfiguration::where('form_type', $request->form_type)
            ->where('field_key', $request->field_key)
            ->first();

        if ($existing) {
            return back()->withErrors(['error' => 'Field with this key already exists.']);
        }

        // Get max display order
        $maxOrder = FormConfiguration::where('form_type', $request->form_type)
            ->max('display_order') ?? 0;

        // Parse conditional_logic if provided as JSON string
        $conditionalLogic = $request->conditional_logic;
        if (is_string($conditionalLogic)) {
            $conditionalLogic = json_decode($conditionalLogic, true);
        }

        // Parse component_config if provided as JSON string
        $componentConfig = $request->component_config;
        if (is_string($componentConfig)) {
            $componentConfig = json_decode($componentConfig, true);
        }

        FormConfiguration::create([
            'form_type' => $request->form_type,
            'field_key' => $request->field_key,
            'field_label' => $request->field_label,
            'field_type' => $request->field_type,
            'is_required' => $request->boolean('is_required'),
            'is_visible' => $request->boolean('is_visible', true),
            'display_order' => $request->display_order ?? ($maxOrder + 1),
            'placeholder' => $request->placeholder,
            'help_text' => $request->help_text,
            'options' => $request->options,
            'section' => $request->section ?? 'general',
            'default_value' => $request->default_value,
            'min_value' => $request->min_value,
            'max_value' => $request->max_value,
            'step_value' => $request->step_value ?? 1,
            'accept_file_types' => $request->accept_file_types,
            'max_file_size' => $request->max_file_size,
            'allow_multiple' => $request->boolean('allow_multiple'),
            'component_config' => $componentConfig,
            'icon' => $request->icon,
            'conditional_logic' => $conditionalLogic,
        ]);

        return back()->with('success', 'Field added successfully!');
    }

    /**
     * Show a form field for editing.
     */
    public function show($id)
    {
        $field = FormConfiguration::findOrFail($id);
        return response()->json($field);
    }

    /**
     * Update a form field.
     */
    public function update(Request $request, $id)
    {
        $field = FormConfiguration::findOrFail($id);

        $request->validate([
            'field_label' => 'required|string|max:255',
            'field_type' => 'required|string|max:50',
            'is_required' => 'boolean',
            'is_visible' => 'boolean',
            'display_order' => 'integer',
            'placeholder' => 'nullable|string',
            'help_text' => 'nullable|string',
            'options' => 'nullable|array',
            'section' => 'nullable|string|max:255',
            'default_value' => 'nullable|string',
            'min_value' => 'nullable|numeric',
            'max_value' => 'nullable|numeric',
            'step_value' => 'nullable|numeric',
            'accept_file_types' => 'nullable|string',
            'max_file_size' => 'nullable|integer',
            'allow_multiple' => 'boolean',
            'component_config' => 'nullable|array',
            'icon' => 'nullable|string|max:100',
            'conditional_logic' => 'nullable|array',
        ]);

        // Parse conditional_logic if provided as JSON string
        $conditionalLogic = $request->conditional_logic;
        if (is_string($conditionalLogic)) {
            $conditionalLogic = json_decode($conditionalLogic, true);
        }

        // Parse component_config if provided as JSON string
        $componentConfig = $request->component_config;
        if (is_string($componentConfig)) {
            $componentConfig = json_decode($componentConfig, true);
        }

        $field->update([
            'field_label' => $request->field_label,
            'field_type' => $request->field_type,
            'is_required' => $request->boolean('is_required'),
            'is_visible' => $request->boolean('is_visible'),
            'display_order' => $request->display_order ?? $field->display_order,
            'placeholder' => $request->placeholder,
            'help_text' => $request->help_text,
            'options' => $request->options,
            'section' => $request->section ?? 'general',
            'default_value' => $request->default_value,
            'min_value' => $request->min_value,
            'max_value' => $request->max_value,
            'step_value' => $request->step_value ?? $field->step_value ?? 1,
            'accept_file_types' => $request->accept_file_types,
            'max_file_size' => $request->max_file_size,
            'allow_multiple' => $request->boolean('allow_multiple'),
            'component_config' => $componentConfig,
            'icon' => $request->icon,
            'conditional_logic' => $conditionalLogic,
        ]);

        return back()->with('success', 'Field updated successfully!');
    }

    /**
     * Delete a form field.
     */
    public function destroy($id)
    {
        $field = FormConfiguration::findOrFail($id);
        $field->delete();

        return back()->with('success', 'Field deleted successfully!');
    }

    /**
     * Toggle field visibility.
     */
    public function toggleVisibility($id)
    {
        $field = FormConfiguration::findOrFail($id);
        $field->update(['is_visible' => !$field->is_visible]);

        return back()->with('success', 'Field visibility updated!');
    }

    /**
     * Reorder fields.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'fields' => 'required|array',
            'fields.*.id' => 'required|exists:form_configurations,id',
            'fields.*.order' => 'required|integer',
        ]);

        foreach ($request->fields as $item) {
            FormConfiguration::where('id', $item['id'])
                ->update(['display_order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
