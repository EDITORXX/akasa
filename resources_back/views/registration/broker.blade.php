<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Associate Registration - Akasa Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #FFF5F5;
            margin: 0;
            padding: 0;
            padding: 0;
        }

        .header-banner {
            background: #D22027;
            color: white;
            padding: 40px;
            text-align: center;
        }

        .header-banner .logo-section {
            margin-bottom: 20px;
        }

        .header-banner .logo-section img {
            height: 60px;
            width: auto;
        }

        .header-banner .logo-section .logo-text {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-top: 10px;
        }

        .header-banner h1 {
            margin: 20px 0 10px 0;
            font-size: 32px;
            font-weight: 700;
        }

        .header-banner p {
            margin: 0;
            font-size: 16px;
            opacity: 0.95;
        }

        .form-container {
            background: #FFF5F5;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control, .form-select {
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
            background: #FFFBF5;
        }

        .form-control:focus, .form-select:focus {
            border-color: #D22027;
            box-shadow: 0 0 0 2px rgba(210, 32, 39, 0.1);
            background: white;
        }

        .form-text {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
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
            width: 100%;
            max-width: 400px;
        }

        .btn-register:hover {
            background: #B01D23;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(210, 32, 39, 0.3);
        }

        .alert {
            border-radius: 8px;
            margin: 20px 0;
        }

        .form-row {
            margin-bottom: 25px;
        }

        .footer-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .footer-links a {
            color: #D22027;
            text-decoration: none;
            font-weight: 600;
            margin: 0 10px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .footer-links a:first-child::after {
            content: " - ";
            color: #D22027;
            margin: 0 10px;
        }

        textarea {
            resize: vertical;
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
        <h1>Associate Registration</h1>
        <p>Register as a Firm or Individual Associate</p>
    </div>

    @if(session('success'))
        <div class="container">
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="container">
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Registration Form -->
    <div class="form-container">
        <form method="POST" action="{{ route('registration.broker') }}" id="brokerForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_token">

            <div class="form-row">
                <label class="form-label"> Firm or Individual Associate <span class="text-danger">*</span></label>
                <select name="registration_type" 
                        id="registration_type"
                        class="form-select @error('registration_type') is-invalid @enderror" 
                        required
                        onchange="toggleRegistrationType()">
                    <option value="">Select Type</option>
                    <option value="firm" {{ old('registration_type') === 'firm' ? 'selected' : '' }}>Firm</option>
                    <option value="individual" {{ old('registration_type') === 'individual' ? 'selected' : '' }}>Individual Associate</option>
                </select>
                @error('registration_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label class="form-label" id="name_label">Company Name <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('company_name') is-invalid @enderror" 
                       name="company_name" 
                       id="company_name"
                       value="{{ old('company_name') }}" 
                       placeholder="Enter company name"
                       required>
                @error('company_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Individual-specific fields -->
            <div id="individual_fields" style="display: none;">
                <div class="form-row">
                    <label class="form-label">Aadhar Number</label>
                    <input type="text" 
                           class="form-control @error('aadhar_number') is-invalid @enderror" 
                           name="aadhar_number" 
                           value="{{ old('aadhar_number') }}" 
                           placeholder="Enter 12-digit Aadhar number"
                           maxlength="20"
                           pattern="[0-9]{12}">
                    @error('aadhar_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <label class="form-label">PAN Number</label>
                    <input type="text" 
                           class="form-control @error('pan_number') is-invalid @enderror" 
                           name="pan_number" 
                           value="{{ old('pan_number') }}" 
                           placeholder="Enter 20-character PAN number"
                           maxlength="20"
                           pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" with pattern="[A-Z0-9]*""
                           style="text-transform: uppercase;">
                    @error('pan_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <label class="form-label">Photo <span class="text-danger">*</span></label>
                    <input type="file" 
                           class="form-control @error('photo') is-invalid @enderror" 
                           name="photo" 
                           accept="image/*">
                    <small class="form-text">Upload your photo (JPG, PNG, max 2MB)</small>
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label class="form-label">Address <span class="text-danger">*</span></label>
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          name="address" 
                          rows="4"
                          placeholder="Enter full address"
                          required>{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                <input type="tel" 
                       class="form-control @error('contact_number') is-invalid @enderror" 
                       name="contact_number" 
                       value="{{ old('contact_number') }}" 
                       placeholder="Enter contact number"
                       required
                       maxlength="10"
                       pattern="[0-9]{10}">
                <small class="form-text">Enter 10-digit contact number</small>
                @error('contact_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="Enter email address"
                       required>
                <small class="form-text">We will send registration confirmation to this email</small>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label class="form-label">Account Details <span class="text-danger">*</span></label>
                <textarea class="form-control @error('account_details') is-invalid @enderror" 
                          name="account_details" 
                          rows="3"
                          placeholder="Enter bank account details (Account Number, IFSC Code, Bank Name)"
                          required>{{ old('account_details') }}</textarea>
                @error('account_details')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label class="form-label">GST Number (Optional)</label>
                <input type="text" 
                       class="form-control @error('gst') is-invalid @enderror" 
                       name="gst" 
                       value="{{ old('gst') }}" 
                       placeholder="Enter GST number (if applicable)"
                       maxlength="50">
                @error('gst')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label class="form-label">RERA Registration Number (Optional)</label>
                <input type="text" 
                       class="form-control @error('rera_reg_no') is-invalid @enderror" 
                       name="rera_reg_no" 
                       value="{{ old('rera_reg_no') }}" 
                       placeholder="Enter RERA registration number (if applicable)">
                @error('rera_reg_no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Username and PIN will be auto-generated -->
            <input type="hidden" name="auto_generate" value="1">

            <button type="submit" class="btn-register">Submit Registration</button>
        </form>

        <div class="footer-links">
            <a href="/">Home</a>
            <a href="{{ route('broker.login') }}">Associate Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleRegistrationType() {
            const registrationType = document.getElementById('registration_type').value;
            const individualFields = document.getElementById('individual_fields');
            const nameLabel = document.getElementById('name_label');
            const companyNameInput = document.getElementById('company_name');
            
            if (registrationType === 'individual') {
                individualFields.style.display = 'block';
                nameLabel.innerHTML = 'Name <span class="text-danger">*</span>';
                companyNameInput.placeholder = 'Enter your full name';
                
                // Make individual fields required
                individualFields.querySelectorAll('input[type="text"], input[type="file"]').forEach(input => {
                    if (input.type === 'file') {
                        input.required = true;
                    } else {
                        input.required = true;
                    }
                });
            } else {
                individualFields.style.display = 'none';
                nameLabel.innerHTML = 'Company Name <span class="text-danger">*</span>';
                companyNameInput.placeholder = 'Enter company name';
                
                // Remove required from individual fields
                individualFields.querySelectorAll('input[type="text"], input[type="file"]').forEach(input => {
                    input.required = false;
                    if (input.type !== 'file') {
                        input.value = '';
                    }
                });
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleRegistrationType();
        });
    </script>
</body>
</html>
