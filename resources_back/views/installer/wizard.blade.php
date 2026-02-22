<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Installation Wizard - Akasa Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .wizard-container {
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .wizard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .wizard-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .wizard-body {
            padding: 40px;
        }
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            position: relative;
        }
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #dee2e6;
            z-index: 0;
        }
        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .step-number {
            width: 50px;
            height: 50px;
            background: #dee2e6;
            color: #6c757d;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 10px;
            transition: all 0.3s;
            border: 3px solid white;
        }
        .step.active .step-number {
            background: #667eea;
            color: white;
            transform: scale(1.1);
        }
        .step.completed .step-number {
            background: #28a745;
            color: white;
        }
        .step-label {
            font-size: 12px;
            color: #6c757d;
            font-weight: 500;
        }
        .step.active .step-label {
            color: #667eea;
            font-weight: 600;
        }
        .step-content {
            min-height: 400px;
        }
        .requirement-item {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 4px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .requirement-item.success {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .requirement-item.error {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .requirement-icon {
            font-size: 24px;
            margin-right: 15px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #667eea;
            margin-top: 30px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        .btn-nav {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-next, .btn-install {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }
        .btn-next:hover, .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .btn-prev {
            background: #6c757d;
            border: none;
            color: white;
        }
        .btn-prev:hover {
            background: #5a6268;
        }
        .alert-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .step-hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="wizard-container">
        <div class="wizard-header">
            <h1><i class="bi bi-gear-fill me-2"></i>Akasa Group Installation Wizard</h1>
            <p>Follow the steps to complete installation</p>
        </div>

        <div class="wizard-body">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="progress-steps">
                <div class="step {{ $step >= 1 ? 'active' : '' }} {{ $step > 1 ? 'completed' : '' }}">
                    <div class="step-number">1</div>
                    <div class="step-label">Requirements</div>
                </div>
                <div class="step {{ $step >= 2 ? 'active' : '' }} {{ $step > 2 ? 'completed' : '' }}">
                    <div class="step-number">2</div>
                    <div class="step-label">Database</div>
                </div>
                <div class="step {{ $step >= 3 ? 'active' : '' }} {{ $step > 3 ? 'completed' : '' }}">
                    <div class="step-number">3</div>
                    <div class="step-label">App Settings</div>
                </div>
                <div class="step {{ $step >= 4 ? 'active' : '' }} {{ $step > 4 ? 'completed' : '' }}">
                    <div class="step-number">4</div>
                    <div class="step-label">Mail Settings</div>
                </div>
                <div class="step {{ $step >= 5 ? 'active' : '' }} {{ $step > 5 ? 'completed' : '' }}">
                    <div class="step-number">5</div>
                    <div class="step-label">Logo</div>
                </div>
                <div class="step {{ $step >= 6 ? 'active' : '' }}">
                    <div class="step-number">6</div>
                    <div class="step-label">Install</div>
                </div>
            </div>

            <form method="POST" action="{{ route('installer.install') }}" id="installForm" enctype="multipart/form-data">
                @csrf

                <!-- Step 1: System Requirements -->
                <div class="step-content" id="step1" style="{{ $step != 1 ? 'display:none;' : '' }}">
                    <h3 class="mb-4"><i class="bi bi-shield-check me-2"></i>System Requirements Check</h3>
                    
                    @if(isset($requirements))
                        <!-- PHP Version -->
                        <div class="requirement-item {{ $requirements['php_version']['satisfied'] ? 'success' : 'error' }}">
                            <i class="bi bi-{{ $requirements['php_version']['satisfied'] ? 'check-circle' : 'x-circle' }} requirement-icon"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $requirements['php_version']['label'] }}</div>
                                <div class="text-muted small">Current: {{ $requirements['php_version']['current'] }} | Required: >= {{ $requirements['php_version']['required'] }}</div>
                            </div>
                            <span class="badge bg-{{ $requirements['php_version']['satisfied'] ? 'success' : 'danger' }}">
                                {{ $requirements['php_version']['satisfied'] ? 'OK' : 'FAIL' }}
                            </span>
                        </div>

                        <!-- PHP Extensions -->
                        <h5 class="mt-4 mb-3">PHP Extensions</h5>
                        @foreach($requirements['extensions'] as $ext => $data)
                            <div class="requirement-item {{ $data['satisfied'] ? 'success' : 'error' }}">
                                <i class="bi bi-{{ $data['satisfied'] ? 'check-circle' : 'x-circle' }} requirement-icon"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ $data['label'] }}</div>
                                    <div class="text-muted small">{{ $ext }}</div>
                                </div>
                                <span class="badge bg-{{ $data['satisfied'] ? 'success' : 'danger' }}">
                                    {{ $data['satisfied'] ? 'Loaded' : 'Missing' }}
                                </span>
                            </div>
                        @endforeach

                        <!-- Directory Permissions -->
                        <h5 class="mt-4 mb-3">Directory Permissions</h5>
                        @foreach($requirements['permissions'] as $key => $perm)
                            <div class="requirement-item {{ $perm['satisfied'] ? 'success' : 'error' }}">
                                <i class="bi bi-{{ $perm['satisfied'] ? 'check-circle' : 'x-circle' }} requirement-icon"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ $perm['label'] }}</div>
                                    <div class="text-muted small">Permission: {{ $perm['permission'] }}</div>
                                </div>
                                <span class="badge bg-{{ $perm['satisfied'] ? 'success' : 'danger' }}">
                                    {{ $perm['satisfied'] ? 'Writable' : 'Not Writable' }}
                                </span>
                            </div>
                        @endforeach

                        @if(!$requirements['overall'])
                            <div class="alert alert-danger mt-4">
                                <i class="bi bi-exclamation-triangle"></i> <strong>Please fix the above issues before proceeding.</strong>
                            </div>
                        @endif
                    @endif

                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-next btn-nav" onclick="nextStep()" {{ isset($requirements) && !$requirements['overall'] ? 'disabled' : '' }}>
                            Next <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Database Configuration -->
                <div class="step-content" id="step2" style="{{ $step != 2 ? 'display:none;' : '' }}">
                    <h3 class="mb-4"><i class="bi bi-database me-2"></i>Database Configuration</h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Database Host <span class="text-danger">*</span></label>
                            <input type="text" name="db_host" class="form-control @error('db_host') is-invalid @enderror" 
                                   value="{{ old('db_host', 'localhost') }}" required placeholder="localhost">
                            @error('db_host')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Database Port <span class="text-danger">*</span></label>
                            <input type="number" name="db_port" class="form-control @error('db_port') is-invalid @enderror" 
                                   value="{{ old('db_port', '3306') }}" required placeholder="3306">
                            @error('db_port')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Database Name <span class="text-danger">*</span></label>
                            <input type="text" name="db_name" class="form-control @error('db_name') is-invalid @enderror" 
                                   value="{{ old('db_name') }}" required placeholder="crm_database">
                            @error('db_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Database will be created if it doesn't exist and you have privileges</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Database Username <span class="text-danger">*</span></label>
                            <input type="text" name="db_user" class="form-control @error('db_user') is-invalid @enderror" 
                                   value="{{ old('db_user') }}" required placeholder="root">
                            @error('db_user')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Database Password</label>
                            <input type="password" name="db_password" class="form-control @error('db_password') is-invalid @enderror" 
                                   value="{{ old('db_password') }}" placeholder="Leave empty if none">
                            @error('db_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev btn-nav" onclick="prevStep()">
                            <i class="bi bi-arrow-left me-2"></i> Previous
                        </button>
                        <button type="button" class="btn btn-next btn-nav" onclick="nextStep()">
                            Next <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 3: App Configuration -->
                <div class="step-content" id="step3" style="{{ $step != 3 ? 'display:none;' : '' }}">
                    <h3 class="mb-4"><i class="bi bi-gear me-2"></i>Application Settings</h3>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Application Name <span class="text-danger">*</span></label>
                            <input type="text" name="app_name" class="form-control @error('app_name') is-invalid @enderror" 
                                   value="{{ old('app_name', 'Akasa Group') }}" required placeholder="Akasa Group">
                            @error('app_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Application URL <span class="text-danger">*</span></label>
                            <input type="url" name="app_url" class="form-control @error('app_url') is-invalid @enderror" 
                                   value="{{ old('app_url', request()->getSchemeAndHttpHost()) }}" required placeholder="https://example.com">
                            @error('app_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Timezone</label>
                            <select name="app_timezone" class="form-control @error('app_timezone') is-invalid @enderror">
                                <option value="UTC" {{ old('app_timezone', 'UTC') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="Asia/Kolkata" {{ old('app_timezone') == 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                                <option value="America/New_York" {{ old('app_timezone') == 'America/New_York' ? 'selected' : '' }}>America/New_York (EST)</option>
                                <option value="Europe/London" {{ old('app_timezone') == 'Europe/London' ? 'selected' : '' }}>Europe/London (GMT)</option>
                            </select>
                            @error('app_timezone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h5 class="section-title mt-4">
                        <i class="bi bi-person-badge me-2"></i>Admin Account
                    </h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admin Name <span class="text-danger">*</span></label>
                            <input type="text" name="admin_name" class="form-control @error('admin_name') is-invalid @enderror" 
                                   value="{{ old('admin_name') }}" required placeholder="Admin User">
                            @error('admin_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admin Username</label>
                            <input type="text" name="admin_username" class="form-control @error('admin_username') is-invalid @enderror" 
                                   value="{{ old('admin_username', 'superadmin') }}" placeholder="superadmin">
                            @error('admin_username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admin Email <span class="text-danger">*</span></label>
                            <input type="email" name="admin_email" class="form-control @error('admin_email') is-invalid @enderror" 
                                   value="{{ old('admin_email') }}" required placeholder="admin@example.com">
                            @error('admin_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admin Phone</label>
                            <input type="tel" name="admin_phone" class="form-control @error('admin_phone') is-invalid @enderror" 
                                   value="{{ old('admin_phone', '9999999999') }}" placeholder="9999999999">
                            @error('admin_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Admin Password <span class="text-danger">*</span></label>
                            <input type="password" name="admin_password" class="form-control @error('admin_password') is-invalid @enderror" 
                                   required minlength="8" placeholder="Minimum 8 characters">
                            @error('admin_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev btn-nav" onclick="prevStep()">
                            <i class="bi bi-arrow-left me-2"></i> Previous
                        </button>
                        <button type="button" class="btn btn-next btn-nav" onclick="nextStep()">
                            Next <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 4: Mail Configuration -->
                <div class="step-content" id="step4" style="{{ $step != 4 ? 'display:none;' : '' }}">
                    <h3 class="mb-4"><i class="bi bi-envelope me-2"></i>Mail Configuration</h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mail Driver <span class="text-danger">*</span></label>
                            <select name="mail_mailer" class="form-control @error('mail_mailer') is-invalid @enderror" required>
                                <option value="smtp" {{ old('mail_mailer', 'smtp') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="sendmail" {{ old('mail_mailer') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="mailgun" {{ old('mail_mailer') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="ses" {{ old('mail_mailer') == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                <option value="postmark" {{ old('mail_mailer') == 'postmark' ? 'selected' : '' }}>Postmark</option>
                            </select>
                            @error('mail_mailer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mail Host <span class="text-danger">*</span></label>
                            <input type="text" name="mail_host" class="form-control @error('mail_host') is-invalid @enderror" 
                                   value="{{ old('mail_host', 'smtp.mailtrap.io') }}" required placeholder="smtp.example.com">
                            @error('mail_host')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mail Port <span class="text-danger">*</span></label>
                            <input type="number" name="mail_port" class="form-control @error('mail_port') is-invalid @enderror" 
                                   value="{{ old('mail_port', '587') }}" required placeholder="587">
                            @error('mail_port')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mail Encryption</label>
                            <select name="mail_encryption" class="form-control @error('mail_encryption') is-invalid @enderror">
                                <option value="tls" {{ old('mail_encryption', 'tls') == 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ old('mail_encryption') == 'ssl' ? 'selected' : '' }}>SSL</option>
                            </select>
                            @error('mail_encryption')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mail Username</label>
                            <input type="text" name="mail_username" class="form-control @error('mail_username') is-invalid @enderror" 
                                   value="{{ old('mail_username') }}" placeholder="your-username">
                            @error('mail_username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mail Password</label>
                            <input type="password" name="mail_password" class="form-control @error('mail_password') is-invalid @enderror" 
                                   value="{{ old('mail_password') }}" placeholder="your-password">
                            @error('mail_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Address <span class="text-danger">*</span></label>
                            <input type="email" name="mail_from_address" class="form-control @error('mail_from_address') is-invalid @enderror" 
                                   value="{{ old('mail_from_address', 'noreply@example.com') }}" required placeholder="noreply@example.com">
                            @error('mail_from_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Name</label>
                            <input type="text" name="mail_from_name" class="form-control @error('mail_from_name') is-invalid @enderror" 
                                   value="{{ old('mail_from_name', 'Akasa Group') }}" placeholder="Akasa Group">
                            @error('mail_from_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev btn-nav" onclick="prevStep()">
                            <i class="bi bi-arrow-left me-2"></i> Previous
                        </button>
                        <button type="button" class="btn btn-next btn-nav" onclick="nextStep()">
                            Next <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 5: Logo Upload -->
                <div class="step-content" id="step5" style="{{ $step != 5 ? 'display:none;' : '' }}">
                    <h3 class="mb-4"><i class="bi bi-image me-2"></i>Logo Upload (Optional)</h3>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> You can upload your company logo. This can be changed later from admin settings.
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Logo</label>
                            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" 
                                   accept="image/jpeg,image/jpg,image/png,image/gif">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Recommended: PNG or JPG, max 2MB</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev btn-nav" onclick="prevStep()">
                            <i class="bi bi-arrow-left me-2"></i> Previous
                        </button>
                        <button type="button" class="btn btn-next btn-nav" onclick="nextStep()">
                            Next <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 6: Installation -->
                <div class="step-content" id="step6" style="{{ $step != 6 ? 'display:none;' : '' }}">
                    <h3 class="mb-4"><i class="bi bi-download me-2"></i>Ready to Install</h3>
                    
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> <strong>All configuration is complete!</strong> Click the Install button below to complete the installation process.
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Important:</strong> Please do not close this page during installation. The process may take a few minutes.
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev btn-nav" onclick="prevStep()">
                            <i class="bi bi-arrow-left me-2"></i> Previous
                        </button>
                        <button type="submit" class="btn btn-install btn-nav" id="installBtn">
                            <i class="bi bi-download me-2"></i> Start Installation
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentStep = {{ $step }};

        function showStep(step) {
            // Hide all steps
            for (let i = 1; i <= 6; i++) {
                document.getElementById('step' + i).style.display = 'none';
            }
            
            // Show current step
            document.getElementById('step' + step).style.display = 'block';
            
            // Update progress indicators
            document.querySelectorAll('.step').forEach((el, index) => {
                const stepNum = index + 1;
                el.classList.remove('active', 'completed');
                if (stepNum < step) {
                    el.classList.add('completed');
                } else if (stepNum === step) {
                    el.classList.add('active');
                }
            });
        }

        function nextStep() {
            if (currentStep < 6) {
                currentStep++;
                // Update URL without reload
                window.history.pushState({}, '', '{{ route("installer.index") }}/step/' + currentStep);
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                // Update URL without reload
                window.history.pushState({}, '', '{{ route("installer.index") }}/step/' + currentStep);
                showStep(currentStep);
            }
        }

        // Show loading state on form submit
        document.getElementById('installForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('installBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Installing...';
        });

        // Initialize step on page load
        showStep(currentStep);
    </script>
</body>
</html>
