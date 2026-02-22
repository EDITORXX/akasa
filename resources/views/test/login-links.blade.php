<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login Links - Akasa Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #F2F2F2 0%, #ffffff 25%, #F2F2F2 50%, #ffffff 75%, #F2F2F2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.2s;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .login-card .card-header {
            font-weight: 600;
        }
        .btn-login {
            width: 100%;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h1 class="display-4 mb-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo" height="50" class="me-2">
                    Test Login Links
                </h1>
                <p class="lead text-muted">Quick access to all login pages</p>
            </div>
        </div>

        <div class="row">
            <!-- Admin Login -->
            <div class="col-md-4 mb-4">
                <div class="card login-card border-primary">
                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-shield-check"></i> Admin Login
                    </div>
                    <div class="card-body">
                        <p class="card-text">Access admin login page</p>
                        <a href="{{ route('admin.login') }}" class="btn btn-primary btn-login" target="_blank">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Admin Login
                        </a>
                    </div>
                </div>
            </div>

            <!-- Manager Login -->
            <div class="col-md-4 mb-4">
                <div class="card login-card border-info">
                    <div class="card-header bg-info text-white">
                        <i class="bi bi-person-badge"></i> Manager Login
                    </div>
                    <div class="card-body">
                        <p class="card-text">Access manager login page</p>
                        <a href="{{ route('manager.login') }}" class="btn btn-info btn-login" target="_blank">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Manager Login
                        </a>
                    </div>
                </div>
            </div>

            <!-- Channel Partner Login -->
            <div class="col-md-4 mb-4">
                <div class="card login-card border-success">
                    <div class="card-header bg-success text-white">
                        <i class="bi bi-building"></i> Channel Partner Login
                    </div>
                    <div class="card-body">
                        <p class="card-text">Access channel partner login page</p>
                        <a href="{{ route('broker.login') }}" class="btn btn-success btn-login" target="_blank">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Channel Partner Login
                        </a>
                    </div>
                </div>
            </div>

            <!-- CRM Login -->
            <div class="col-md-4 mb-4">
                <div class="card login-card border-warning">
                    <div class="card-header bg-warning text-dark">
                        <i class="bi bi-people"></i> CRM Login
                    </div>
                    <div class="card-body">
                        <p class="card-text">Access CRM login page</p>
                        <a href="{{ route('crm.login') }}" class="btn btn-warning btn-login" target="_blank">
                            <i class="bi bi-box-arrow-in-right"></i> Go to CRM Login
                        </a>
                    </div>
                </div>
            </div>

            <!-- Customer Registration -->
            <div class="col-md-4 mb-4">
                <div class="card login-card border-secondary">
                    <div class="card-header bg-secondary text-white">
                        <i class="bi bi-person-plus"></i> Customer Registration
                    </div>
                    <div class="card-body">
                        <p class="card-text">Public customer registration form</p>
                        <a href="{{ route('registration.customer') }}" class="btn btn-secondary btn-login" target="_blank">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Customer Registration
                        </a>
                    </div>
                </div>
            </div>

            <!-- Channel Partner Registration -->
            <div class="col-md-4 mb-4">
                <div class="card login-card border-danger">
                    <div class="card-header bg-danger text-white">
                        <i class="bi bi-building-add"></i> Channel Partner Registration
                    </div>
                    <div class="card-body">
                        <p class="card-text">Public channel partner registration form</p>
                        <a href="{{ route('registration.broker') }}" class="btn btn-danger btn-login" target="_blank">
                            <i class="bi bi-box-arrow-in-right"></i> Go to Channel Partner Registration
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Info Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-info-circle"></i> Quick Info
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Test Credentials (if seeded):</h5>
                                <ul class="list-unstyled">
                                    <li><strong>Admin:</strong> Check database for admin user</li>
                                    <li><strong>Manager:</strong> Check TestUsersSeeder</li>
                                    <li><strong>Channel Partner:</strong> Check TestUsersSeeder</li>
                                    <li><strong>CRM:</strong> Check TestUsersSeeder</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Routes:</h5>
                                <ul class="list-unstyled">
                                    <li><code>/admin/login</code> - Admin login</li>
                                    <li><code>/manager/login</code> - Manager login</li>
                                    <li><code>/broker/login</code> - Channel Partner login</li>
                                    <li><code>/crm/login</code> - CRM login</li>
                                    <li><code>/register/customer</code> - Customer registration</li>
                                    <li><code>/register/broker</code> - Channel Partner registration</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Links (if logged in) -->
        @auth
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <i class="bi bi-speedometer2"></i> Dashboard Access
                    </div>
                    <div class="card-body">
                        <p>You are logged in as: <strong>{{ auth()->user()->username }}</strong> ({{ ucfirst(auth()->user()->role) }})</p>
                        <a href="{{ route('dashboard.index') }}" class="btn btn-success">
                            <i class="bi bi-speedometer2"></i> Go to Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endauth
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

