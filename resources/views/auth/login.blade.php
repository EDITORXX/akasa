<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Centralized Login - Akasa Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 50%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Geometric mesh background pattern - red */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                linear-gradient(0deg, transparent 24%, rgba(210, 32, 39, 0.03) 25%, rgba(210, 32, 39, 0.03) 26%, transparent 27%, transparent 74%, rgba(210, 32, 39, 0.03) 75%, rgba(210, 32, 39, 0.03) 76%, transparent 77%, transparent),
                linear-gradient(90deg, transparent 24%, rgba(210, 32, 39, 0.03) 25%, rgba(210, 32, 39, 0.03) 26%, transparent 27%, transparent 74%, rgba(210, 32, 39, 0.03) 75%, rgba(210, 32, 39, 0.03) 76%, transparent 77%, transparent);
            background-size: 60px 60px;
            z-index: 0;
            animation: meshMove 20s linear infinite;
        }

        @keyframes meshMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }

        /* Glowing dots animation - red */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(210, 32, 39, 0.15) 2px, transparent 2px),
                radial-gradient(circle at 80% 70%, rgba(228, 58, 62, 0.15) 3px, transparent 3px),
                radial-gradient(circle at 40% 80%, rgba(210, 32, 39, 0.12) 2px, transparent 2px),
                radial-gradient(circle at 90% 20%, rgba(228, 58, 62, 0.12) 2px, transparent 2px),
                radial-gradient(circle at 60% 50%, rgba(210, 32, 39, 0.1) 2px, transparent 2px);
            background-size: 200% 200%, 250% 250%, 180% 180%, 220% 220%, 190% 190%;
            animation: dotsMove 15s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes dotsMove {
            0%, 100% { background-position: 0% 0%, 100% 100%, 50% 80%, 90% 20%, 60% 50%; }
            50% { background-position: 100% 100%, 0% 0%, 80% 20%, 10% 80%, 40% 30%; }
        }

        .login-container {
            max-width: 450px;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 
                0 8px 32px rgba(210, 32, 39, 0.15),
                0 0 0 1px rgba(210, 32, 39, 0.1) inset,
                0 0 50px rgba(210, 32, 39, 0.1);
            position: relative;
            z-index: 1;
            border: 2px solid rgba(210, 32, 39, 0.2);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header img {
            height: 50px;
            margin-bottom: 15px;
            filter: brightness(0) invert(1);
        }

        .login-header h1 {
            font-size: 28px;
            color: #D22027;
            margin-bottom: 10px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(210, 32, 39, 0.2);
        }

        .login-header p {
            color: #666;
            font-size: 14px;
            margin-bottom: 0;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 18px;
            background: linear-gradient(135deg, #D22027 0%, #E43A3E 100%);
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(210, 32, 39, 0.4);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            display: block;
            font-size: 14px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #D22027;
        }

        .form-control {
            padding: 14px 16px;
            border-radius: 12px;
            border: 2px solid rgba(210, 32, 39, 0.2);
            background: #ffffff;
            color: #333;
            transition: all 0.3s;
        }

        .form-control::placeholder {
            color: rgba(102, 102, 102, 0.5);
        }

        .form-control:focus {
            border-color: #D22027;
            background: #ffffff;
            box-shadow: 
                0 0 0 3px rgba(210, 32, 39, 0.1),
                0 0 20px rgba(210, 32, 39, 0.2);
            outline: none;
        }

        .input-group {
            position: relative;
        }

        .input-group-text {
            background: rgba(210, 32, 39, 0.05);
            border: 2px solid rgba(210, 32, 39, 0.2);
            border-right: none;
            border-radius: 12px 0 0 12px;
            padding: 14px 16px;
            color: #D22027;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .input-group:focus-within .input-group-text {
            border-color: #D22027;
            background: rgba(210, 32, 39, 0.1);
            color: #D22027;
        }

        .input-group button#togglePin {
            background: rgba(210, 32, 39, 0.05);
            border: 2px solid rgba(210, 32, 39, 0.2);
            border-left: none;
            border-radius: 0 12px 12px 0;
            color: #D22027;
            padding: 14px 16px;
        }

        .input-group:focus-within button#togglePin {
            border-color: #D22027;
            background: rgba(210, 32, 39, 0.1);
            color: #D22027;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #D22027 0%, #E43A3E 100%);
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(210, 32, 39, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(210, 32, 39, 0.6);
            background: linear-gradient(135deg, #E43A3E 0%, #F55A5F 100%);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .links {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(210, 32, 39, 0.2);
        }

        .links a {
            color: #666;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
        }

        .links a:hover {
            color: #D22027;
            text-shadow: 0 2px 4px rgba(210, 32, 39, 0.2);
        }

        .links .text-muted {
            color: rgba(102, 102, 102, 0.5);
        }

        .info-box {
            background: rgba(210, 32, 39, 0.15);
            border-left: 4px solid #D22027;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
        }

        .info-box i {
            color: #D22027;
            margin-right: 8px;
        }

        .alert {
            background: rgba(210, 32, 39, 0.1);
            border: 1px solid rgba(210, 32, 39, 0.3);
            color: #D22027;
            border-radius: 10px;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border-color: rgba(40, 167, 69, 0.3);
            color: #28a745;
        }

        .text-muted {
            color: rgba(102, 102, 102, 0.7) !important;
        }

        .invalid-feedback {
            color: #ff6b6b;
            font-size: 13px;
            margin-top: 5px;
        }

        .is-invalid {
            border-color: #ff6b6b !important;
        }

        .is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.2) !important;
        }

        @media (max-width: 576px) {
            .login-container {
                padding: 30px 20px;
                border-radius: 20px;
            }

            .login-header h1 {
                font-size: 24px;
            }
        }

        /* Additional glow effects - red */
        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(210, 32, 39, 0.08) 0%, transparent 70%);
            animation: pulseGlow 4s ease-in-out infinite;
            z-index: -1;
            pointer-events: none;
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="{{ asset('logo.png') }}" alt="Akasha Logo" onerror="this.style.display='none'">
            <h1>Akasa Earth Developer Partner Portal</h1>
        </div>

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="username">
                    <i class="bi bi-person"></i> Username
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
                           placeholder="Enter your username">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="phone">
                    <i class="bi bi-phone"></i> Phone Number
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
                           placeholder="Enter your phone number">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="pin">
                    <i class="bi bi-lock"></i> PIN
                    <small class="text-muted">(Required if set for your account)</small>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                    <input type="password" 
                           class="form-control @error('pin') is-invalid @enderror" 
                           id="pin" 
                           name="pin" 
                           autocomplete="current-password"
                           placeholder="Enter your PIN">
                    <button type="button" class="btn btn-outline-secondary" id="togglePin" onclick="togglePinVisibility()">
                        <i class="bi bi-eye" id="pinEyeIcon"></i>
                    </button>
                    @error('pin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <small class="text-muted">If your account has a PIN set, it is required for login.</small>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @error('credentials')
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @enderror

            <button type="submit" class="btn btn-primary" id="loginBtn">
                <i class="bi bi-box-arrow-in-right"></i> Login to Dashboard
            </button>
        </form>

        <div class="links">
            <a href="/"><i class="bi bi-house"></i> Home</a>
            <span class="text-muted">|</span>
            <a href="{{ route('registration.broker') }}"><i class="bi bi-person-plus"></i> Register as Channel Partner</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePinVisibility() {
            const pinInput = document.getElementById('pin');
            const eyeIcon = document.getElementById('pinEyeIcon');
            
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

        // Show loading state on form submit
        document.getElementById('loginForm').addEventListener('submit', function() {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
        });
    </script>
</body>
</html>


