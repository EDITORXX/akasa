<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Installation - Akasa Group</title>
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
        .install-container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .install-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .install-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .install-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        .install-body {
            padding: 40px;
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
        .section-title:first-child {
            margin-top: 0;
        }
        .btn-install {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 14px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .btn-install:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }
        .step-number {
            width: 40px;
            height: 40px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .step-label {
            font-size: 12px;
            color: #666;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .info-box i {
            color: #2196F3;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <h1><i class="bi bi-gear-fill me-2"></i>Akasa Group Installation</h1>
            <p>Complete the installation to get started</p>
        </div>

        <div class="install-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error') || session('info'))
                <div class="alert alert-{{ session('error') ? 'danger' : 'info' }} alert-dismissible fade show" role="alert">
                    <i class="bi bi-{{ session('error') ? 'exclamation-triangle' : 'info-circle' }}"></i> 
                    {{ session('error') ?? session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="bi bi-exclamation-triangle"></i> Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="info-box">
                <i class="bi bi-info-circle"></i>
                <strong>Important:</strong> Make sure you have your database credentials ready. The installer will create the database if you have privileges.
            </div>

            <div class="progress-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-label">Database</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">App Settings</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Admin User</div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-label">Install</div>
                </div>
            </div>

            <form method="POST" action="{{ route('installer.install') }}" id="installForm" enctype="multipart/form-data">
                @csrf

                <h5 class="section-title">
                    <i class="bi bi-database me-2"></i>Database Configuration
                </h5>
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

                <h5 class="section-title">
                    <i class="bi bi-gear me-2"></i>Application Settings
                </h5>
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
                        <label class="form-label">Logo Upload (Optional)</label>
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" 
                               accept="image/jpeg,image/jpg,image/png,image/gif">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Recommended: PNG or JPG, max 2MB</small>
                    </div>
                </div>

                <h5 class="section-title">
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
                        <label class="form-label">Admin Email <span class="text-danger">*</span></label>
                        <input type="email" name="admin_email" class="form-control @error('admin_email') is-invalid @enderror" 
                               value="{{ old('admin_email') }}" required placeholder="admin@example.com">
                        @error('admin_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admin Phone Number</label>
                        <input type="tel" name="admin_phone" class="form-control @error('admin_phone') is-invalid @enderror" 
                               value="{{ old('admin_phone', '9999999999') }}" placeholder="9999999999">
                        @error('admin_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admin Password <span class="text-danger">*</span></label>
                        <input type="password" name="admin_password" class="form-control @error('admin_password') is-invalid @enderror" 
                               required minlength="8" placeholder="Minimum 8 characters">
                        @error('admin_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                </div>

                @if(config('app.installer_key'))
                <h5 class="section-title">
                    <i class="bi bi-shield-lock me-2"></i>Security
                </h5>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Installer Key <span class="text-danger">*</span></label>
                        <input type="text" name="installer_key" class="form-control @error('installer_key') is-invalid @enderror" 
                               value="{{ old('installer_key') }}" required placeholder="Enter installer key">
                        @error('installer_key')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Required installer key to proceed</small>
                    </div>
                </div>
                @endif

                <div class="mt-4">
                    <button type="submit" class="btn btn-install" id="installBtn">
                        <i class="bi bi-download me-2"></i>Start Installation
                    </button>
                </div>

                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i class="bi bi-shield-check"></i> This installation will create your database, run migrations, and set up your admin account.
                    </small>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show loading state on form submit
        document.getElementById('installForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('installBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Installing...';
        });

        // Password strength indicator (optional enhancement)
        const passwordInput = document.querySelector('input[name="admin_password"]');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const value = this.value;
                if (value.length < 8) {
                    this.setCustomValidity('Password must be at least 8 characters');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
    </script>
</body>
</html>

