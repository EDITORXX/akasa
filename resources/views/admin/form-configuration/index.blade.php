@extends('layouts.app')

@section('title', 'Form Builder - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-1"><i class="bi bi-file-earmark-text me-2"></i>Form Builder</h2>
                            <p class="text-muted mb-0">Manage and customize form fields for Customer and Channel Partner registration forms</p>
                        </div>
                        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addFieldModal">
                            <i class="bi bi-plus-circle me-2"></i> Add New Field
                        </button>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Form Type Tabs -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs" id="formTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer-form" type="button">
                                <i class="bi bi-person me-2"></i>Customer Registration Form
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="broker-tab" data-bs-toggle="tab" data-bs-target="#broker-form" type="button">
                                <i class="bi bi-building me-2"></i>Channel Partner Registration Form
                            </button>
                        </li>
                        @if(isset($allFormTypes))
                            @foreach($allFormTypes as $formType)
                                @if(!in_array($formType, ['customer_registration', 'broker_registration']))
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="{{ $formType }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $formType }}-form" type="button">
                                            <i class="bi bi-file-earmark-text me-2"></i>{{ ucfirst(str_replace('_', ' ', $formType)) }}
                                        </button>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Tab Content -->
                <div class="card-body">
                    <div class="tab-content" id="formTabsContent">
                        <!-- Customer Form -->
                        <div class="tab-pane fade show active" id="customer-form" role="tabpanel">
                            @if(empty($customerForm) || (is_array($customerForm) && empty($customerForm)) || (is_object($customerForm) && $customerForm->isEmpty()))
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle me-2"></i>No fields configured for Customer Registration Form. Click "Add New Field" to get started.
                                </div>
                            @else
                                @foreach($customerForm as $section => $fields)
                                    @if(!empty($fields) && (is_array($fields) || (is_object($fields) && $fields->isNotEmpty())))
                                        <div class="card mb-4 border-0 shadow-sm">
                                            <div class="card-header bg-light">
                                                <h5 class="mb-0">
                                                    <i class="bi bi-folder me-2"></i>{{ $section ?? 'General Fields' }}
                                                    <span class="badge bg-primary ms-2">{{ is_array($fields) ? count($fields) : $fields->count() }}</span>
                                                </h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th width="5%">Order</th>
                                                <th width="15%">Field Key</th>
                                                <th width="20%">Label</th>
                                                <th width="10%">Type</th>
                                                <th width="8%">Required</th>
                                                <th width="8%">Visible</th>
                                                <th width="24%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($fields as $field)
                                                <tr>
                                                        <td>{{ $field->display_order }}</td>
                                                        <td><code class="text-primary">{{ $field->field_key }}</code></td>
                                                        <td>{{ $field->field_label }}</td>
                                                        <td><span class="badge bg-info">{{ $field->field_type }}</span></td>
                                                        <td class="text-center">
                                                            @if($field->is_required)
                                                                <span class="badge bg-danger"><i class="bi bi-check-circle"></i> Yes</span>
                                                            @else
                                                                <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> No</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($field->is_visible)
                                                                <span class="badge bg-success"><i class="bi bi-eye"></i> Yes</span>
                                                            @else
                                                                <span class="badge bg-warning"><i class="bi bi-eye-slash"></i> No</span>
                                                            @endif
                                                        </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-primary" onclick="editField({{ $field->id }})">
                                                            <i class="bi bi-pencil"></i> Edit
                                                        </button>
                                                        <form action="{{ route('admin.forms.toggle-visibility', $field->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-warning">
                                                                <i class="bi bi-eye"></i> Toggle
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('admin.forms.destroy', $field->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this field?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="bi bi-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <!-- Channel Partner Form -->
                        <div class="tab-pane fade" id="broker-form" role="tabpanel">
                            @if(empty($brokerForm) || (is_array($brokerForm) && empty($brokerForm)) || (is_object($brokerForm) && $brokerForm->isEmpty()))
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle me-2"></i>No fields configured for Channel Partner Registration Form. Click "Add New Field" to get started.
                                </div>
                            @else
                                @foreach($brokerForm as $section => $fields)
                                    @if(!empty($fields) && (is_array($fields) || (is_object($fields) && $fields->isNotEmpty())))
                                        <div class="card mb-4 border-0 shadow-sm">
                                            <div class="card-header bg-light">
                                                <h5 class="mb-0">
                                                    <i class="bi bi-folder me-2"></i>{{ $section ?? 'General Fields' }}
                                                    <span class="badge bg-primary ms-2">{{ is_array($fields) ? count($fields) : $fields->count() }}</span>
                                                </h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th width="5%"><i class="bi bi-sort-numeric-down me-1"></i>Order</th>
                                                                <th width="15%"><i class="bi bi-key me-1"></i>Field Key</th>
                                                                <th width="20%"><i class="bi bi-tag me-1"></i>Label</th>
                                                                <th width="10%"><i class="bi bi-type me-1"></i>Type</th>
                                                                <th width="8%" class="text-center"><i class="bi bi-asterisk me-1"></i>Required</th>
                                                                <th width="8%" class="text-center"><i class="bi bi-eye me-1"></i>Visible</th>
                                                                <th width="24%" class="text-center"><i class="bi bi-gear me-1"></i>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($fields as $field)
                                                                <tr>
                                                                    <td>{{ $field->display_order }}</td>
                                                                    <td><code class="text-primary">{{ $field->field_key }}</code></td>
                                                                    <td>{{ $field->field_label }}</td>
                                                                    <td><span class="badge bg-info">{{ $field->field_type }}</span></td>
                                                                    <td class="text-center">
                                                                        @if($field->is_required)
                                                                            <span class="badge bg-danger"><i class="bi bi-check-circle"></i> Yes</span>
                                                                        @else
                                                                            <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> No</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($field->is_visible)
                                                                            <span class="badge bg-success"><i class="bi bi-eye"></i> Yes</span>
                                                                        @else
                                                                            <span class="badge bg-warning"><i class="bi bi-eye-slash"></i> No</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <div class="btn-group btn-group-sm" role="group">
                                                                            <button type="button" class="btn btn-outline-primary" onclick="editField({{ $field->id }})" title="Edit Field">
                                                                                <i class="bi bi-pencil"></i>
                                                                            </button>
                                                                            <form action="{{ route('admin.forms.toggle-visibility', $field->id) }}" method="POST" class="d-inline">
                                                                                @csrf
                                                                                <button type="submit" class="btn btn-outline-warning" title="Toggle Visibility">
                                                                                    <i class="bi bi-eye"></i>
                                                                                </button>
                                                                            </form>
                                                                            <form action="{{ route('admin.forms.destroy', $field->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this field? This action cannot be undone.');">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="btn btn-outline-danger" title="Delete Field">
                                                                                    <i class="bi bi-trash"></i>
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        
                        @if(isset($allForms) && isset($allFormTypes))
                            @foreach($allFormTypes as $formType)
                                @if(!in_array($formType, ['customer_registration', 'broker_registration']))
                                    <div class="tab-pane fade" id="{{ $formType }}-form" role="tabpanel">
                                        @if(empty($allForms[$formType]) || (is_array($allForms[$formType]) && empty($allForms[$formType])) || (is_object($allForms[$formType]) && $allForms[$formType]->isEmpty()))
                                            <div class="alert alert-info text-center">
                                                <i class="bi bi-info-circle me-2"></i>No fields configured for {{ ucfirst(str_replace('_', ' ', $formType)) }} Form. Click "Add New Field" to get started.
                                            </div>
                                        @else
                                            @foreach($allForms[$formType] as $section => $fields)
                                                @if(!empty($fields) && (is_array($fields) || (is_object($fields) && $fields->isNotEmpty())))
                                                    <div class="card mb-4 border-0 shadow-sm">
                                                        <div class="card-header bg-light">
                                                            <h5 class="mb-0">
                                                                <i class="bi bi-folder me-2"></i>{{ $section ?? 'General Fields' }}
                                                                <span class="badge bg-primary ms-2">{{ is_array($fields) ? count($fields) : $fields->count() }}</span>
                                                            </h5>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive">
                                                                <table class="table table-hover mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th width="5%">Order</th>
                                                                            <th width="15%">Field Key</th>
                                                                            <th width="20%">Label</th>
                                                                            <th width="10%">Type</th>
                                                                            <th width="8%" class="text-center">Required</th>
                                                                            <th width="8%" class="text-center">Visible</th>
                                                                            <th width="24%" class="text-center">Actions</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($fields as $field)
                                                                            <tr>
                                                                                <td>{{ $field->display_order }}</td>
                                                                                <td><code class="text-primary">{{ $field->field_key }}</code></td>
                                                                                <td>{{ $field->field_label }}</td>
                                                                                <td><span class="badge bg-info">{{ $field->field_type }}</span></td>
                                                                                <td class="text-center">
                                                                                    @if($field->is_required)
                                                                                        <span class="badge bg-danger"><i class="bi bi-check-circle"></i> Yes</span>
                                                                                    @else
                                                                                        <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> No</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    @if($field->is_visible)
                                                                                        <span class="badge bg-success"><i class="bi bi-eye"></i> Yes</span>
                                                                                    @else
                                                                                        <span class="badge bg-warning"><i class="bi bi-eye-slash"></i> No</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <div class="btn-group btn-group-sm" role="group">
                                                                                        <button type="button" class="btn btn-outline-primary" onclick="editField({{ $field->id }})" title="Edit Field">
                                                                                            <i class="bi bi-pencil"></i>
                                                                                        </button>
                                                                                        <form action="{{ route('admin.forms.toggle-visibility', $field->id) }}" method="POST" class="d-inline">
                                                                                            @csrf
                                                                                            <button type="submit" class="btn btn-outline-warning" title="Toggle Visibility">
                                                                                                <i class="bi bi-eye"></i>
                                                                                            </button>
                                                                                        </form>
                                                                                        <form action="{{ route('admin.forms.destroy', $field->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this field? This action cannot be undone.');">
                                                                                            @csrf
                                                                                            @method('DELETE')
                                                                                            <button type="submit" class="btn btn-outline-danger" title="Delete Field">
                                                                                                <i class="bi bi-trash"></i>
                                                                                            </button>
                                                                                        </form>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Field Modal -->
<div class="modal fade" id="addFieldModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add New Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="fieldForm" method="POST">
                @csrf
                <div id="formMethod" style="display: none;"></div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Form Type <span class="text-danger">*</span></label>
                            <select name="form_type" id="form_type" class="form-select" required>
                                <option value="customer_registration">Customer Registration</option>
                                <option value="broker_registration">Channel Partner Registration</option>
                                @if(isset($allFormTypes))
                                    @foreach($allFormTypes as $formType)
                                        @if(!in_array($formType, ['customer_registration', 'broker_registration']))
                                            <option value="{{ $formType }}">{{ ucfirst(str_replace('_', ' ', $formType)) }}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            <small class="text-muted">Or enter a new form type: <input type="text" id="new_form_type" class="form-control form-control-sm mt-1" placeholder="e.g., employee_registration" onchange="if(this.value) document.getElementById('form_type').innerHTML += '<option value=\''+this.value+'\'>'+this.value+'</option>'; this.value = '';"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Field Key <span class="text-danger">*</span></label>
                            <input type="text" name="field_key" id="field_key" class="form-control" required placeholder="e.g., client_name">
                            <small class="text-muted">Unique identifier (snake_case)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Field Label <span class="text-danger">*</span></label>
                            <input type="text" name="field_label" id="field_label" class="form-control" required placeholder="e.g., Client Name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Field Type <span class="text-danger">*</span></label>
                            <select name="field_type" id="field_type" class="form-select" required onchange="handleFieldTypeChange()">
                                <optgroup label="Basic Inputs">
                                    <option value="text">Text Input</option>
                                    <option value="email">Email</option>
                                    <option value="tel">Phone</option>
                                    <option value="password">Password</option>
                                    <option value="number">Number</option>
                                    <option value="textarea">Textarea</option>
                                    <option value="autocomplete">Auto-complete</option>
                                </optgroup>
                                <optgroup label="Selection">
                                    <option value="select">Dropdown (Select)</option>
                                    <option value="multiselect">Multi-select Dropdown</option>
                                    <option value="checkbox">Checkbox</option>
                                    <option value="checkbox_group">Checkbox Group</option>
                                    <option value="radio">Radio Buttons</option>
                                    <option value="switch">Switch / Toggle</option>
                                </optgroup>
                                <optgroup label="File & Media">
                                    <option value="file">File Upload</option>
                                    <option value="image">Image Upload</option>
                                    <option value="camera">Camera Capture</option>
                                    <option value="signature">Signature Pad</option>
                                </optgroup>
                                <optgroup label="Date & Time">
                                    <option value="date">Date Picker</option>
                                    <option value="time">Time Picker</option>
                                    <option value="datetime">Date-Time Picker</option>
                                    <option value="daterange">Date Range</option>
                                </optgroup>
                                <optgroup label="Location">
                                    <option value="location">GPS Location</option>
                                    <option value="pincode">Pincode Auto-fill</option>
                                </optgroup>
                                <optgroup label="Financial">
                                    <option value="slider">Slider Input</option>
                                </optgroup>
                                <optgroup label="Advanced">
                                    <option value="rating">Rating Stars</option>
                                    <option value="tags">Tags / Chips</option>
                                    <option value="repeater">Repeater (Add More)</option>
                                    <option value="otp">OTP Verification</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" id="section" class="form-control" placeholder="e.g., Customer Details">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" id="display_order" class="form-control" min="0">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Placeholder</label>
                            <input type="text" name="placeholder" id="placeholder" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Help Text</label>
                            <textarea name="help_text" id="help_text" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-12 mb-3" id="optionsContainer" style="display: none;">
                            <label class="form-label">Options <small class="text-muted">JSON format: [{"value":"opt1","label":"Option 1"}]</small></label>
                            <textarea name="options" id="options" class="form-control" rows="4" placeholder='[{"value":"opt1","label":"Option 1"},{"value":"opt2","label":"Option 2"}]'></textarea>
                            <small class="text-muted">Required for: Select, Multi-select, Checkbox Group, Radio, Rating</small>
                        </div>
                        
                        <div class="col-md-6 mb-3" id="minValueContainer" style="display: none;">
                            <label class="form-label">Min Value</label>
                            <input type="number" name="min_value" id="min_value" class="form-control" step="0.01">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="maxValueContainer" style="display: none;">
                            <label class="form-label">Max Value</label>
                            <input type="number" name="max_value" id="max_value" class="form-control" step="0.01">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="stepValueContainer" style="display: none;">
                            <label class="form-label">Step Value</label>
                            <input type="number" name="step_value" id="step_value" class="form-control" step="0.01" value="1">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="acceptFileTypesContainer" style="display: none;">
                            <label class="form-label">Accept File Types</label>
                            <input type="text" name="accept_file_types" id="accept_file_types" class="form-control" placeholder="e.g., image/*, .pdf,.doc">
                            <small class="text-muted">For file/image uploads</small>
                        </div>
                        
                        <div class="col-md-6 mb-3" id="maxFileSizeContainer" style="display: none;">
                            <label class="form-label">Max File Size (KB)</label>
                            <input type="number" name="max_file_size" id="max_file_size" class="form-control" min="1">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="allow_multiple" id="allow_multiple" value="1">
                                <label class="form-check-label" for="allow_multiple">Allow Multiple (for files/select)</label>
                            </div>
                        </div>
                        
                        <div class="col-md-12 mb-3" id="componentConfigContainer" style="display: none;">
                            <label class="form-label">Component Config (JSON) <small class="text-muted">Advanced settings</small></label>
                            <textarea name="component_config" id="component_config" class="form-control" rows="3" placeholder='{"rows": 4, "length": 6}'></textarea>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon Class <small class="text-muted">e.g., bi bi-person</small></label>
                            <input type="text" name="icon" id="icon" class="form-control" placeholder="bi bi-person">
                        </div>
                        
                        <div class="col-md-12 mb-3" id="conditionalLogicContainer">
                            <label class="form-label">Conditional Logic <small class="text-muted">Show this field when another field has specific value</small></label>
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="conditional_field" id="conditional_field" class="form-control" placeholder="Field Key">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="conditional_value" id="conditional_value" class="form-control" placeholder="Value">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addConditionalLogic()">Add Condition</button>
                                </div>
                            </div>
                            <input type="hidden" name="conditional_logic" id="conditional_logic">
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_required" id="is_required" value="1">
                                <label class="form-check-label" for="is_required">Required Field</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_visible" id="is_visible" value="1" checked>
                                <label class="form-check-label" for="is_visible">Visible</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Field</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Handle field type changes
    function handleFieldTypeChange() {
        const fieldType = document.getElementById('field_type').value;
        const optionsContainer = document.getElementById('optionsContainer');
        const minValueContainer = document.getElementById('minValueContainer');
        const maxValueContainer = document.getElementById('maxValueContainer');
        const stepValueContainer = document.getElementById('stepValueContainer');
        const acceptFileTypesContainer = document.getElementById('acceptFileTypesContainer');
        const maxFileSizeContainer = document.getElementById('maxFileSizeContainer');
        const componentConfigContainer = document.getElementById('componentConfigContainer');
        
        // Show options for selection types
        const needsOptions = ['select', 'multiselect', 'checkbox_group', 'radio', 'rating', 'autocomplete'];
        optionsContainer.style.display = needsOptions.includes(fieldType) ? 'block' : 'none';
        
        // Show min/max/step for number and slider
        const needsMinMax = ['number', 'slider'];
        minValueContainer.style.display = needsMinMax.includes(fieldType) ? 'block' : 'none';
        maxValueContainer.style.display = needsMinMax.includes(fieldType) ? 'block' : 'none';
        stepValueContainer.style.display = needsMinMax.includes(fieldType) ? 'block' : 'none';
        
        // Show file settings for file/image/camera
        const needsFileSettings = ['file', 'image', 'camera'];
        acceptFileTypesContainer.style.display = needsFileSettings.includes(fieldType) ? 'block' : 'none';
        maxFileSizeContainer.style.display = needsFileSettings.includes(fieldType) ? 'block' : 'none';
        
        // Show component config for advanced components
        const needsConfig = ['repeater', 'otp', 'textarea', 'daterange'];
        componentConfigContainer.style.display = needsConfig.includes(fieldType) ? 'block' : 'none';
    }
    
    function addConditionalLogic() {
        const field = document.getElementById('conditional_field').value;
        const value = document.getElementById('conditional_value').value;
        if (field && value) {
            document.getElementById('conditional_logic').value = JSON.stringify({
                field: field,
                value: value
            });
            alert('Conditional logic added: Show this field when "' + field + '" equals "' + value + '"');
        }
    }

    // Set form action for add
    document.getElementById('fieldForm').action = '{{ route("admin.forms.store") }}';

    // Add new form type to dropdown
    function addNewFormType() {
        const newFormTypeInput = document.getElementById('new_form_type');
        const newFormType = newFormTypeInput.value.trim().toLowerCase().replace(/\s+/g, '_');
        
        if (!newFormType) {
            alert('Please enter a form type name');
            return;
        }
        
        // Validate format (alphanumeric and underscores only)
        if (!/^[a-z0-9_]+$/.test(newFormType)) {
            alert('Form type can only contain lowercase letters, numbers, and underscores');
            return;
        }
        
        const formTypeSelect = document.getElementById('form_type');
        
        // Check if already exists
        const exists = Array.from(formTypeSelect.options).some(option => option.value === newFormType);
        if (exists) {
            alert('This form type already exists');
            return;
        }
        
        // Add to dropdown
        const option = document.createElement('option');
        option.value = newFormType;
        option.textContent = newFormType.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        formTypeSelect.appendChild(option);
        formTypeSelect.value = newFormType;
        
        // Clear input
        newFormTypeInput.value = '';
        
        // Show success message
        alert('New form type "' + newFormType + '" added! You can now add fields to this form.');
        
        // Refresh page to show new form tab (optional)
        // window.location.reload();
    }

    function editField(id) {
        // Fetch field data and populate modal
        fetch(`/admin/forms/fields/${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Field';
                document.getElementById('form_type').value = data.form_type;
                document.getElementById('field_key').value = data.field_key;
                document.getElementById('field_key').readOnly = true;
                document.getElementById('field_label').value = data.field_label;
                document.getElementById('field_type').value = data.field_type;
                handleFieldTypeChange(); // Trigger to show/hide relevant fields
                document.getElementById('section').value = data.section || '';
                document.getElementById('display_order').value = data.display_order;
                document.getElementById('placeholder').value = data.placeholder || '';
                document.getElementById('help_text').value = data.help_text || '';
                document.getElementById('options').value = data.options ? JSON.stringify(data.options, null, 2) : '';
                document.getElementById('is_required').checked = data.is_required;
                document.getElementById('is_visible').checked = data.is_visible;
                document.getElementById('min_value').value = data.min_value || '';
                document.getElementById('max_value').value = data.max_value || '';
                document.getElementById('step_value').value = data.step_value || '1';
                document.getElementById('accept_file_types').value = data.accept_file_types || '';
                document.getElementById('max_file_size').value = data.max_file_size || '';
                document.getElementById('allow_multiple').checked = data.allow_multiple || false;
                document.getElementById('component_config').value = data.component_config ? JSON.stringify(data.component_config, null, 2) : '';
                document.getElementById('icon').value = data.icon || '';
                if (data.conditional_logic) {
                    document.getElementById('conditional_field').value = data.conditional_logic.field || '';
                    document.getElementById('conditional_value').value = data.conditional_logic.value || '';
                    document.getElementById('conditional_logic').value = JSON.stringify(data.conditional_logic);
                }
                
                // Update form action
                document.getElementById('fieldForm').action = `/admin/forms/fields/${id}`;
                document.getElementById('formMethod').innerHTML = '<input type="hidden" name="_method" value="PUT">';
                
                // Show modal
                new bootstrap.Modal(document.getElementById('addFieldModal')).show();
            });
    }

    // Reset form when modal is closed
    document.getElementById('addFieldModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('fieldForm').reset();
        document.getElementById('field_key').readOnly = false;
        document.getElementById('modalTitle').textContent = 'Add New Field';
        document.getElementById('fieldForm').action = '{{ route("admin.forms.store") }}';
        document.getElementById('formMethod').innerHTML = '';
        document.getElementById('optionsContainer').style.display = 'none';
    });
</script>
@endsection

@push('styles')
<style>
    .rating-stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .rating-stars input[type="radio"] {
        display: none;
    }
    .rating-stars label.star {
        font-size: 2em;
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s;
    }
    .rating-stars input[type="radio"]:checked ~ label.star,
    .rating-stars label.star:hover,
    .rating-stars label.star:hover ~ label.star {
        color: #ffc107;
    }
    .autocomplete-suggestions {
        position: absolute;
        background: white;
        border: 1px solid #ddd;
        border-top: none;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        width: 100%;
    }
    .autocomplete-suggestion {
        padding: 10px;
        cursor: pointer;
    }
    .autocomplete-suggestion:hover {
        background: #f0f0f0;
    }
    .tags-container {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    .signature-pad-wrapper canvas {
        background: white;
    }
    .otp-digit {
        width: 50px;
        height: 50px;
        font-size: 1.5em;
    }
</style>
@endpush

