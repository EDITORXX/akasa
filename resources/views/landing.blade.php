 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akasa Group - Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #D22027 0%, #E43A3E 50%, #F2F2F2 100%);
            min-height: 100vh;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .landing-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .header-section img {
            height: 60px;
            margin-bottom: 20px;
        }
        .header-section h1 {
            color: #D22027;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .header-section p {
            color: #666;
            font-size: 1.1rem;
        }
        .section-title {
            color: white;
            font-weight: 600;
            margin: 30px 0 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .access-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            transition: all 0.3s ease;
            border: none;
            height: 100%;
        }
        .access-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        .access-card .card-header {
            font-weight: 600;
            font-size: 1.1rem;
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
            padding: 15px 20px;
        }
        .access-card .card-body {
            padding: 25px;
        }
        .access-card .card-text {
            color: #666;
            margin-bottom: 15px;
            min-height: 40px;
        }
        .btn-access {
            width: 100%;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-access:hover {
            transform: scale(1.05);
        }
        .quick-info-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .badge-custom {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        @media (max-width: 768px) {
            .header-section {
                padding: 25px;
            }
            .header-section h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <!-- Header Section -->
        <div class="header-section">
            <img src="{{ asset('logo.png') }}" alt="Akasha Logo">
            <h1 class="display-4">Akasa Group</h1>
            <p class="lead">Akasa Earth Developer Partner Portal</p>
            <span class="badge bg-danger badge-custom">Quick Access Portal</span>
        </div>

        <!-- Centralized Login Form Section -->
        <h2 class="section-title">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </h2>
        <div class="row g-4 mb-4">
            <div class="col-md-12">
                <div class="card access-card" style="border: 3px solid #007bff; border-radius: 15px;">
                    <div class="card-header bg-primary text-white text-center" style="border-radius: 12px 12px 0 0;">
                        <h4 class="mb-0">
                            <i class="bi bi-box-arrow-in-right"></i> Centralized Login
                        </h4>
                        <small class="d-block mt-2">Single login for all users (Admin, Manager, Channel Partner, CRM)</small>
                    </div>
                    <div class="card-body" style="padding: 30px;">
                        <form method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="username" class="form-label">
                                        <i class="bi bi-person"></i> Username <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                        <input type="text" 
                                               class="form-control @error('username') is-invalid @enderror" 
                                               id="username" 
                                               name="username" 
                                               value="{{ old('username') }}" 
                                               required 
                                               autocomplete="username"
                                               autofocus
                                               placeholder="Enter username">
                                        @error('username')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="phone" class="form-label">
                                        <i class="bi bi-phone"></i> Phone Number <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                        <input type="tel" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" 
                                               name="phone" 
                                               value="{{ old('phone') }}" 
                                               required 
                                               autocomplete="tel"
                                               placeholder="Enter phone number">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="pin" class="form-label">
                                        <i class="bi bi-lock"></i> PIN
                                        <small class="text-muted">(Required if set)</small>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                                        <input type="password" 
                                               class="form-control @error('pin') is-invalid @enderror" 
                                               id="pin" 
                                               name="pin" 
                                               autocomplete="current-password"
                                               placeholder="Enter PIN">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePin" onclick="togglePinVisibility()">
                                            <i class="bi bi-eye" id="pinEyeIcon"></i>
                                        </button>
                                        @error('pin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @error('credentials')
                                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                    <i class="bi bi-exclamation-triangle"></i> {{ $message }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @enderror

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5" id="loginBtn">
                                    <i class="bi bi-box-arrow-in-right"></i> Login to Dashboard
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Forms Section -->
        <h2 class="section-title">
            <i class="bi bi-file-earmark-text"></i> Registration Forms
        </h2>
        <div class="row g-4">
            <!-- Customer Registration -->
            <div class="col-md-6">
                <div class="card access-card border-secondary">
                    <div class="card-header bg-secondary text-white">
                        <i class="bi bi-person-plus"></i> Customer Registration
                    </div>
                    <div class="card-body">
                        <p class="card-text">Public customer registration form for new leads and customers</p>
                        <a href="{{ route('registration.customer') }}" class="btn btn-secondary btn-access">
                            <i class="bi bi-file-earmark-plus"></i> Go to Customer Form
                        </a>
                    </div>
                </div>
            </div>

            <!-- Channel Partner Registration -->
            <div class="col-md-6">
                <div class="card access-card border-danger">
                    <div class="card-header bg-danger text-white">
                        <i class="bi bi-building-add"></i> Channel Partner Registration
                    </div>
                    <div class="card-body">
                        <p class="card-text">Public channel partner registration form for new partner firms and individuals</p>
                        <a href="{{ route('registration.broker') }}" class="btn btn-danger btn-access">
                            <i class="bi bi-file-earmark-plus"></i> Go to Channel Partner Form
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePinVisibility() {
            const pinInput = document.getElementById('pin');
            const eyeIcon = document.getElementById('pinEyeIcon');
            
            if (pinInput && eyeIcon) {
                if (pinInput.type === 'password') {
                    pinInput.type = 'text';
                    eyeIcon.classList.remove('bi-eye');
                    eyeIcon.classList.add('bi-eye-slash');
                } else {
                    pinInput.type = 'password';
                    eyeIcon.classList.remove('bi-eye-slash');
                    eyeIcon.classList.add('bi-eye');
                }
            }
        }

        // Show loading state on form submit
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                const loginBtn = document.getElementById('loginBtn');
                if (loginBtn) {
                    loginBtn.disabled = true;
                    loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
                }
            });
        }
    </script>
</body>
</html>

