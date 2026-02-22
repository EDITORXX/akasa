<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Registration - Akasa Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #FFF5F5;
            margin: 0;
            padding: 0;
        }

        .header-banner {
            background: #D22027;
            color: white;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-banner .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-banner .logo-section img {
            height: 50px;
            width: auto;
        }

        .header-banner .logo-section .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: white;
        }

        .header-banner .title-section {
            flex: 1;
        }

        .header-banner .title-section h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .header-banner .title-section p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .welcome-box {
            background: #D4EDDA;
            border: 1px solid #C3E6CB;
            border-radius: 8px;
            padding: 15px 20px;
            margin: 20px 40px;
            color: #155724;
            font-size: 14px;
        }

        .form-container {
            background: #FFF5F5;
            padding: 20px 40px 40px 40px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control, .form-select {
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #D22027;
            box-shadow: 0 0 0 2px rgba(210, 32, 39, 0.1);
        }

        .budget-group {
            display: flex;
            gap: 10px;
        }

        .budget-group .form-control {
            flex: 1;
        }

        .budget-group .form-select {
            width: 120px;
        }

        .date-input-wrapper {
            position: relative;
        }

        .date-input-wrapper .bi-calendar {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
        }

        .date-input-wrapper .form-control {
            padding-right: 40px;
        }

        .file-upload-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-upload-wrapper .btn-file {
            background: #D22027;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .file-upload-wrapper .file-name {
            color: #666;
            font-size: 14px;
        }

        .btn-register {
            background: #D22027;
            color: white;
            border: none;
            padding: 15px 60px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            margin: 30px auto;
            display: block;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-register:hover {
            background: #B01D23;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(210, 32, 39, 0.3);
        }

        .alert {
            border-radius: 8px;
            margin: 20px 40px;
            padding: 15px 20px;
            font-size: 16px;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .form-row {
            margin-bottom: 20px;
        }

        .form-section {
            background: white;
            border-radius: 8px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            color: #D22027;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #D22027;
        }
    </style>
</head>
<body>
    <!-- Red Header Banner -->
    <div class="header-banner">
        <div class="logo-section">
            <img src="{{ asset('logo.png') }}" alt="Akasa Logo">
            <div class="logo-text">AKASA</div>
        </div>
        <div class="title-section">
            <h1>Akasa Earth Developer Partner Portal</h1>
            <p>Customer Registration Form</p>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="welcome-box">
        👋 Welcome! Please fill out the form below to register a new customer.
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center" style="gap: 10px;">
            <i class="bi bi-check-circle-fill" style="font-size: 24px; color: #28a745;"></i>
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Registration Form -->
    <div class="form-container">
        <!-- Auto-Fill Button -->
        <div class="text-end mb-3">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="autoFillForm()">
                <i class="bi bi-magic"></i> Auto Fill Dummy Data
            </button>
        </div>
        
        <form method="POST" action="{{ route('registration.customer') }}" enctype="multipart/form-data" id="customerForm">
            @csrf
            <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_token">

            <!-- Section 1: Company/Individual Selection -->
            <div class="form-section">
                <h3 class="section-title">Company/Individual Selection</h3>
                
                <div class="row form-row">
                    <div class="col-md-6">
                        <label class="form-label">Lead Type / Source <span class="text-danger">*</span></label>
                        <select name="registration_type" 
                                id="registration_type"
                                class="form-select @error('registration_type') is-invalid @enderror" 
                                required
                                onchange="toggleEmployeeSelection()">
                            <option value="">Select</option>
                            <option value="direct_visit" {{ old('registration_type') === 'direct_visit' ? 'selected' : '' }}>Direct Visit</option>
                            <option value="associate_firm" {{ old('registration_type') === 'associate_firm' ? 'selected' : '' }}>Associate Firm</option>
                            <option value="individual" {{ old('registration_type') === 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                        @error('registration_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Broker Selection (shown when Associate Firm or Individual is selected) -->
                <div class="row form-row" id="broker_selection_row" style="display: none;">
                    <div class="col-md-6">
                        <label class="form-label">Select <span id="broker_label_text">Firm</span> <span class="text-danger">*</span></label>
                        <select name="broker_id" 
                                id="broker_id"
                                class="form-select @error('broker_id') is-invalid @enderror"
                                onchange="loadEmployeesForBroker()">
                            <option value="">Select</option>
                            <!-- Options will be populated dynamically via JavaScript -->
                        </select>
                        @error('broker_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Employee Selection (shown only when Associate Firm is selected and broker is chosen) -->
                <div class="row form-row" id="employee_selection_row" style="display: none;">
                    <div class="col-md-6">
                        <label class="form-label">Select Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" 
                                id="employee_id"
                                class="form-select @error('employee_id') is-invalid @enderror">
                            <option value="">Select Employee</option>
                            <!-- Employees will be loaded via AJAX -->
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Customer Details (Dynamic Fields) -->
            @if(isset($formFields) && $formFields->isNotEmpty())
                @foreach($formFields as $section => $fields)
                    @if($section !== 'Company/Individual Selection' && $section !== null && $fields->isNotEmpty())
                        <div class="form-section">
                            <h3 class="section-title">{{ $section ?? 'Customer Details' }}</h3>
                            
                            <div class="row form-row">
                                @foreach($fields as $field)
                                    @if($field->is_visible && !in_array($field->field_key, ['registration_type', 'broker_id', 'employee_id']))
                                        @include('components.dynamic-field', ['field' => $field])
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
                
                @php
                    $hasCustomerDetails = $formFields->has('Customer Details') && $formFields->get('Customer Details')?->isNotEmpty();
                @endphp
                
                @if(!$hasCustomerDetails)
                    <!-- Show complete static fallback if Customer Details section is missing -->
                    @include('registration.partials.customer-details-static')
                @endif
            @else
                <!-- Fallback to static form if dynamic fields not available -->
                @include('registration.partials.customer-details-static')
            @endif

            <button type="submit" class="btn-register">Register Customer</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/form-components.js') }}"></script>
    <script>
        // Store broker data from server
        const firmsData = @json(isset($firms) ? $firms : []);
        const individualsData = @json(isset($individuals) ? $individuals : []);

        function toggleEmployeeSelection() {
            const registrationType = document.getElementById('registration_type').value;
            const brokerRow = document.getElementById('broker_selection_row');
            const employeeRow = document.getElementById('employee_selection_row');
            const brokerSelect = document.getElementById('broker_id');
            const employeeSelect = document.getElementById('employee_id');
            const brokerLabel = document.getElementById('broker_label_text');
            
            // Reset all selections
            brokerSelect.value = '';
            employeeSelect.value = '';
            employeeRow.style.display = 'none';
            employeeSelect.removeAttribute('required');
            employeeSelect.innerHTML = '<option value="">Select Employee</option>';
            
            // Show broker selection for Associate Firm or Individual
            if (registrationType === 'associate_firm' || registrationType === 'individual') {
                brokerRow.style.display = 'block';
                brokerSelect.setAttribute('required', 'required');
                
                // Populate broker dropdown based on type
                brokerSelect.innerHTML = '<option value="">Select</option>';
                
                if (registrationType === 'associate_firm') {
                    brokerLabel.textContent = 'Firm';
                    // Add firms
                    firmsData.forEach(broker => {
                        const option = document.createElement('option');
                        option.value = broker.id;
                        option.textContent = broker.company_name;
                        if ('{{ old("broker_id") }}' == broker.id) {
                            option.selected = true;
                        }
                        brokerSelect.appendChild(option);
                    });
                } else {
                    brokerLabel.textContent = 'Individual';
                    // Add individuals
                    individualsData.forEach(broker => {
                        const option = document.createElement('option');
                        option.value = broker.id;
                        option.textContent = broker.company_name;
                        if ('{{ old("broker_id") }}' == broker.id) {
                            option.selected = true;
                        }
                        brokerSelect.appendChild(option);
                    });
                }
                
                // Load employees if broker is already selected (for form errors)
                const oldBrokerId = '{{ old("broker_id") }}';
                if (oldBrokerId && registrationType === 'associate_firm') {
                    setTimeout(() => loadEmployeesForBroker(), 100);
                }
            } else {
                brokerRow.style.display = 'none';
                brokerSelect.removeAttribute('required');
            }
        }

        function loadEmployeesForBroker() {
            const registrationType = document.getElementById('registration_type').value;
            const brokerId = document.getElementById('broker_id').value;
            const employeeRow = document.getElementById('employee_selection_row');
            const employeeSelect = document.getElementById('employee_id');
            
            // Only load employees for Associate Firm
            if (registrationType === 'associate_firm' && brokerId) {
                // Fetch employees via AJAX
                fetch(`/api/brokers/${brokerId}/employees`)
                    .then(response => response.json())
                    .then(data => {
                        employeeSelect.innerHTML = '<option value="">Select Employee</option>';
                        if (data.employees && data.employees.length > 0) {
                            data.employees.forEach(employee => {
                                const option = document.createElement('option');
                                option.value = employee.id;
                                option.textContent = employee.employee_name;
                                employeeSelect.appendChild(option);
                            });
                            employeeRow.style.display = 'block';
                            employeeSelect.setAttribute('required', 'required');
                        } else {
                            employeeRow.style.display = 'none';
                            employeeSelect.removeAttribute('required');
                        }
                    })
                    .catch(error => {
                        console.error('Error loading employees:', error);
                        employeeRow.style.display = 'none';
                        employeeSelect.removeAttribute('required');
                    });
            } else {
                employeeRow.style.display = 'none';
                employeeSelect.removeAttribute('required');
            }
        }

        // Auto-fill form with dummy data
        function autoFillForm() {
            // Get first firm and individual IDs if available
            const firstFirmId = firmsData.length > 0 ? firmsData[0].id : '';
            const firstIndividualId = individualsData.length > 0 ? individualsData[0].id : '';
            
            // Set registration type to Associate Firm
            document.getElementById('registration_type').value = 'associate_firm';
            toggleEmployeeSelection();
            
            // Wait a bit for broker dropdown to populate, then select first firm
            setTimeout(() => {
                if (firstFirmId) {
                    document.getElementById('broker_id').value = firstFirmId;
                    loadEmployeesForBroker();
                    
                    // Wait for employees to load, then select first employee
                    setTimeout(() => {
                        const employeeSelect = document.getElementById('employee_id');
                        if (employeeSelect.options.length > 1) {
                            employeeSelect.value = employeeSelect.options[1].value;
                        }
                    }, 500);
                }
            }, 300);
            
            // Fill customer details
            const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
            
            document.querySelector('input[name="client_name"]').value = 'Rahul Sharma';
            document.querySelector('input[name="client_contact_number"]').value = '9876543210';
            document.querySelector('input[name="occupation"]').value = 'Software Engineer';
            document.querySelector('input[name="current_living_city"]').value = 'Noida';
            document.querySelector('input[name="visit_date"]').value = today;
            document.querySelector('input[name="preferred_size"]').value = '3BHK';
            document.querySelector('input[name="client_budget"]').value = '50';
            document.querySelector('select[name="budget_currency"]').value = 'lakhs';
            document.querySelector('select[name="finalize_time_period"]').value = '3 months';
            document.querySelector('select[name="purpose"]').value = 'End Use';
            document.querySelector('textarea[name="remark"]').value = 'Looking for a spacious 3BHK apartment in a good locality with modern amenities.';
            
            // Show success message
            alert('Form auto-filled with dummy data! You can now submit or modify any fields.');
        }

        // Check on page load if form was submitted with errors
        document.addEventListener('DOMContentLoaded', function() {
            toggleEmployeeSelection();
        });
    </script>
</body>
</html>
